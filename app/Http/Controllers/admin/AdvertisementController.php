<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\AdvertisementRequest;
use App\Models\admin\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class AdvertisementController extends Controller
{
    public function index(Request $request)
    {
        $query = Advertisement::query()
            ->when($request->srcText, function($q, $srcText) {
                $q->where(function($query) use ($srcText) {
                    $query->where("title", "like", "%{$srcText}%")
                        ->orWhere('sub_title', 'like', "%{$srcText}%");
                });
            })

            ->when($request->srcDateFrom, function($q, $srcDateFrom) {
                $q->whereDate('created_at', '>=', $srcDateFrom);
            })
            ->when($request->srcDateTo, function($q, $srcDateTo) {
                $q->whereDate('created_at', '<=', $srcDateTo);
            })
            
            ->when($request->srcCategory, function($q, $brand) {
                $q->whereIn('category', (array)$brand);
            });
        $records = $query->latest('id')->paginate(20);
        
        $search = $request;
        
        return view('admin.advertisement.index', compact('records', 'search'));
    }
    
    public function create()
    {
        return view('admin.advertisement.create');
    }

    public function store(AdvertisementRequest $request)
    {
        
        // log incoming request for debugging
        Log::info('Advertisement store request', $request->only([
            'uploaded_file_name', 'uploaded_file_type', 'file_name'
        ]));

        $storeData = $request->validated();

        // if chunk upload already provided a filename, use it instead of normal file
        if ($request->filled('uploaded_file_name')) {
            $storeData['file_name'] = $request->uploaded_file_name;
            // map incoming string type to integer constant
            $storeData['file_type'] = $request->uploaded_file_type === 'video'
                ? Advertisement::TYPE_VIDEO
                : Advertisement::TYPE_IMAGE;
                
        } elseif ($request->hasFile('file_name')) {
            $file = $request->file('file_name');
            $extension = strtolower($file->getClientOriginalExtension());
            
            $videoExtensions = ['mp4','webm','ogg'];

            $fileType = in_array($extension, $videoExtensions)
                            ? 'video'
                            : 'image';

            $filename = time().'_'.$fileType.'.'.$extension;

            $uploaded = Storage::putFileAs(
                'advertisement',
                $file,
                $filename
            );

            if ($uploaded) {
                $storeData['file_name'] = $filename;
                $storeData['file_type'] = $fileType === 'video'
                    ? Advertisement::TYPE_VIDEO
                    : Advertisement::TYPE_IMAGE;
                // no previous file during create
            }
        }

        // ensure we don't include nulls accidentally
        if (array_key_exists('file_name', $storeData) && $storeData['file_name'] === null) {
            unset($storeData['file_name']);
        }
        if (array_key_exists('file_type', $storeData) && $storeData['file_type'] === null) {
            unset($storeData['file_type']);
        }

        $storeData['stock_quantity'] = $request->quantity;
        $storeData['created_by'] = Auth::user()->id;
        $isInsert = Advertisement::create($storeData);

        if ($isInsert) {
            session()->flash('successMessage', 'News created successfully!');
        } else {
            session()->flash('errorMessage', 'News creating failed!');
        }

        // return back();
        return redirect()->action([self::class, 'index']);
    }

    public function show($id)
    {
        $data = Advertisement::findorfail($id);
        return view('admin.advertisement.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Advertisement::findorfail($id);
        return view('admin.advertisement.edit', compact( 'data'));
    }

    public function update(AdvertisementRequest $request, $id)
    {
        $data = Advertisement::findOrFail($id);

        Log::info('Advertisement update request', $request->only([
            'uploaded_file_name', 'uploaded_file_type', 'file_name'
        ]));

        $updateNews = $request->validated();

        // deal with chunk upload result first
        if ($request->filled('uploaded_file_name')) {

            $updateNews['file_name'] = $request->uploaded_file_name;

            // $updateNews['file_type'] =
            //     $request->uploaded_file_type === 'video'
            //     ? Advertisement::TYPE_VIDEO
            //     : Advertisement::TYPE_IMAGE;
            $updateNews['file_type'] = $request->uploaded_file_type;

            //===============================================
            $filNam = explode('.', $request->uploaded_file_name) ?? null;
            // $updateNews['file_type'] = end( $filNam );                

            // delete old
            if (!empty($data->file_name)) {
                Storage::delete(
                    'advertisement/'.$data->file_name
                );
            }
        }

        // otherwise normal file input fallback
        elseif ($request->hasFile('file_name')) {
            $file = $request->file('file_name');
            $filename = time().'.'.$file->getClientOriginalExtension();

            $isUploaded = Storage::putFileAs(
                'advertisement',
                $file,
                $filename
            );

            if ($isUploaded) {

                $updateNews['file_name'] = $filename;

                // determine file_type based on extension
                // $extension = strtolower($file->getClientOriginalExtension());
                // $videoExtensions = ['mp4','webm','ogg'];
                // $updateNews['file_type'] = in_array($extension, $videoExtensions)
                //     ? Advertisement::TYPE_VIDEO
                //     : Advertisement::TYPE_IMAGE;

                //===============================================
                // $filNam = explode('.', $request->uploaded_file_name) ?? null;
                // $updateNews['file_type'] = end( $filNam ); 
                $updateNews['file_type'] = $request->uploaded_file_type;

                if (!empty($data->file_name)) {
                    Storage::delete('advertisement/'.$data->file_name);
                }
            }
        }

        // prevent accidental null overwrite when no new file was provided
        if (array_key_exists('file_name', $updateNews) && $updateNews['file_name'] === null) {
            unset($updateNews['file_name']);
        }
        if (array_key_exists('file_type', $updateNews) && $updateNews['file_type'] === null) {
            unset($updateNews['file_type']);
        }


        $updateNews['updated_by'] = Auth::user()->id;
        $isUpdated = $data->update($updateNews);
        
        // dd($updateNews);
                
        if ($isUpdated) {
            session()->flash('successMessage', 'advertisement updated successfully!');
        } else {
            session()->flash('errorMessage', 'advertisement updating failed!');
        }
        
        return redirect()->action([self::class, 'index']);
        // return redirect(route('advertisement.show', $id));
    }

    public function destroy($id)
    {
        $data = Advertisement::findOrFail($id);
        $isDelete = $data->delete();

        if ($isDelete) {
            Storage::delete('advertisement/' . $data->file_name);        
            
            session()->flash('successMessage', 'advertisement delete successfully!');
        } else {
            session()->flash('errorMessage', 'advertisement deleting failed!');
        }
        return redirect()->action([self::class, 'index']);
    }

    public function isactive(Request $request){
        // \DB::enableQueryLog();
        $id = $request->id;
        $status = $request->status;
        $data = Advertisement::findOrFail($id);
        $updateData['is_active'] = $status;
        $updateData['updated_by'] = Auth::user()->id;
        $isUpdated = $data->update($updateData);

        if ($isUpdated) {
            session()->flash('successMessage', 'Data updated successfully!');
        } else {
            session()->flash('errorMessage', 'Data update failed!');
        }
        return back();
    }


    public function chunkUpload(Request $request)
    {
        try {
            // Log all request data for debugging
            Log::info('Chunk upload request', [
                'files' => array_keys($request->allFiles()),
                'inputs' => $request->except('file'),
                'headers' => $request->header('content-type')
            ]);

            // Try multiple possible field names for the chunk file
            $chunk = $request->file('file') ?? $request->file('resumableChunkFile');
            
            if (!$chunk) {
                Log::warning('No chunk file found in request', ['all_files' => array_keys($request->allFiles())]);
                return response()->json(['error' => 'No file received'], 400);
            }
            $identifier = $request->resumableIdentifier;
            $chunkNumber = $request->resumableChunkNumber;
            $totalChunks = $request->resumableTotalChunks;
            $filename = $request->resumableFilename;

            // Validate parameters
            if (!$identifier || !$chunkNumber || !$totalChunks || !$filename) {
                return response()->json(['error' => 'Missing chunk parameters'], 400);
            }

            $tempPath = storage_path("app/chunks/" . $identifier);

            // Create directory if it doesn't exist
            if (!file_exists($tempPath)) {
                if (!mkdir($tempPath, 0777, true)) {
                    return response()->json(['error' => 'Failed to create temp directory'], 500);
                }
            }

            // Move chunk to temp location
            if (!$chunk->move($tempPath, $chunkNumber)) {
                return response()->json(['error' => 'Failed to move chunk'], 500);
            }

            Log::info('Chunk uploaded', ['identifier' => $identifier, 'chunk' => $chunkNumber, 'total' => $totalChunks]);

            // Check if all chunks are present
            $uploadedChunks = count(glob($tempPath . '/*'));
            if ($uploadedChunks == $totalChunks) {
                // Merge chunks
                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                $videoExtensions = ['mp4', 'webm', 'ogg'];
                $type = in_array($extension, $videoExtensions) ? 'video' : 'image';
                $finalName = time() . '_' . $type . '.' . $extension;
                $finalPath = storage_path('app/public/advertisement/' . $finalName);

                // Ensure public/advertisement directory exists
                $publicAdDir = storage_path('app/public/advertisement');
                if (!file_exists($publicAdDir)) {
                    mkdir($publicAdDir, 0777, true);
                }

                $out = fopen($finalPath, 'ab');
                if (!$out) {
                    return response()->json(['error' => 'Cannot open destination file'], 500);
                }

                for ($i = 1; $i <= $totalChunks; $i++) {
                    $chunkFile = $tempPath . '/' . $i;
                    if (!file_exists($chunkFile)) {
                        fclose($out);
                        return response()->json(['error' => "Chunk $i is missing"], 500);
                    }

                    $in = fopen($chunkFile, 'rb');
                    if (!$in) {
                        fclose($out);
                        return response()->json(['error' => "Cannot read chunk $i"], 500);
                    }

                    stream_copy_to_stream($in, $out);
                    fclose($in);
                }

                fclose($out);

                // Clean up temp directory
                File::deleteDirectory($tempPath);

                Log::info('Merge complete', ['file' => $finalName, 'type' => $type]);

                // map string type to integer constant before responding
                $intType = $type === 'video' ? Advertisement::TYPE_VIDEO : Advertisement::TYPE_IMAGE;

                return response()->json([
                    'filename' => $finalName,
                    'file_type' => $intType
                ]);
            }

            return response()->json(['status' => 'chunk_received']);

        } catch (\Exception $e) {
            Log::error('Chunk upload error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Upload failed: ' . $e->getMessage()], 500);
        }
    }
}
