$('#enerji').change(function() {
  // Tüm enerji tiplerinin div'lerini önce gizle
  $('[id$="-min"], [id$="-max"], [id$="-ort"]').addClass('d-none');
  
  // Seçili tüm değerleri al
  var selectedValues = $(this).val();
  
  if (selectedValues) {
      // Her seçili değer için ilgili div'leri göster
      selectedValues.forEach(function(value) {
          $('#' + value + '-min, #' + value + '-max, #' + value + '-ort').removeClass('d-none');
      });
  }
});