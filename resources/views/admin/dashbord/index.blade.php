@extends('layouts.app')

@section('content')
    
    <div class="col-lg-6">
        <div class="card mb-4">
        <div class="card-header border-0">
            <div class="d-flex justify-content-between">
            <h3 class="card-title">Sales</h3>
            <a
                href="javascript:void(0);"
                class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                >View Report</a
            >
            </div>
        </div>
        <div class="card-body">
            <div class="d-flex">
            <p class="d-flex flex-column">
                <span class="fw-bold fs-5">$18,230.00</span> <span>Sales Over Time</span>
            </p>
            <p class="ms-auto d-flex flex-column text-end">
                <span class="text-success"> <i class="bi bi-arrow-up"></i> 33.1% </span>
                <span class="text-secondary">Since Past Year</span>
            </p>
            </div>
            <!-- /.d-flex -->
            <div class="position-relative mb-4"><div id="sales-chart"></div></div>
            <div class="d-flex flex-row justify-content-end">
            <span class="me-2">
                <i class="bi bi-square-fill text-primary"></i> This year
            </span>
            <span> <i class="bi bi-square-fill text-secondary"></i> Last year </span>
            </div>
        </div>
        </div>
        
    </div>                
    
@endsection

@push('scripts')
   

    {{-- CHART --}}
    <script
      src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
      integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
      crossorigin="anonymous"
    ></script>

    <script>
      // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
      // IT'S ALL JUST JUNK FOR DEMO
      // ++++++++++++++++++++++++++++++++++++++++++
    
      const visitors_chart_options = {
        series: [
          {
            name: 'High - 2023',
            data: [100, 120, 170, 167, 180, 177, 160],
          },
          {
            name: 'Low - 2023',
            data: [60, 80, 70, 67, 80, 77, 100],
          },
        ],
        chart: {
          height: 200,
          type: 'line',
          toolbar: {
            show: false,
          },
        },
        colors: ['#0d6efd', '#adb5bd'],
        stroke: {
          curve: 'smooth',
        },
        grid: {
          borderColor: '#e7e7e7',
          row: {
            colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
            opacity: 0.5,
          },
        },
        legend: {
          show: false,
        },
        markers: {
          size: 1,
        },
        xaxis: {
          categories: ['22th', '23th', '24th', '25th', '26th', '27th', '28th'],
        },
      };

      const visitors_chart = new ApexCharts(
        document.querySelector('#visitors-chart'),
        visitors_chart_options,
      );
      visitors_chart.render();

      const sales_chart_options = {
        series: [
          {
            name: 'Net Profit',
            data: [44, 55, 57, 56, 61, 58, 63, 60, 66],
          },
          {
            name: 'Revenue',
            data: [76, 85, 101, 98, 87, 105, 91, 114, 94],
          },
          {
            name: 'Free Cash Flow',
            data: [35, 41, 36, 26, 45, 48, 52, 53, 41],
          },
        ],
        chart: {
          type: 'bar',
          height: 200,
        },
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: '55%',
            endingShape: 'rounded',
          },
        },
        legend: {
          show: false,
        },
        colors: ['#0d6efd', '#20c997', '#ffc107'],
        dataLabels: {
          enabled: false,
        },
        stroke: {
          show: true,
          width: 2,
          colors: ['transparent'],
        },
        xaxis: {
          categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
        },
        fill: {
          opacity: 1,
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return '$ ' + val + ' thousands';
            },
          },
        },
      };

      const sales_chart = new ApexCharts(
        document.querySelector('#sales-chart'),
        sales_chart_options,
      );
      sales_chart.render();
    </script>
@endpush