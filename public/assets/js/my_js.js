
  function getAbbreviation(str, maxLength = 3) {
      // Remove non-alphabetic characters and convert to uppercase
      const cleanedStr = str.replace(/[^a-zA-Z]/g, '').toUpperCase();
      
      if (cleanedStr.length <= maxLength) {
        return cleanedStr; // Return full if already short (e.g., "RED" → "RED")
      } else {
        return cleanedStr.substring(0, maxLength); // "BLACK" → "BLA" (or "BLK" if adjusted)
      }
  }

  function generateVariantSKU(productName, color, size) {
      const productCode = getAbbreviation(productName); // "T-SHIRT" → "TSH"
      const colorCode = getColorCode(color);           // "BLACK" → "BLK"
      const sizeCode = size.toUpperCase();             // "M" → "M"
    
      return `${productCode}-${colorCode}-${sizeCode}`; // "TSH-BLK-M"
  }

  $( "#navbarsearch, .navbarsearch" ).on( "click", function() {
    $('#searchbar_holder').slideToggle('fast');
  } );