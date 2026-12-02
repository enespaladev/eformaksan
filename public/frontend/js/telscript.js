$(function () {
    var input = document.querySelectorAll("input[name=telefon2]");
    var iti_el = $('.iti.iti--allow-dropdown.iti--separate-dial-code');
    if (iti_el.length) {
        iti.destroy();
    }
    for (var i = 0; i < input.length; i++) {
        iti = intlTelInput(input[i], {
            autoHideDialCode: false,
            autoPlaceholder: "aggressive",
            initialCountry: "auto",
            separateDialCode: true,
            preferredCountries: ['us', 'tr'],
            customPlaceholder: function (selectedCountryPlaceholder, selectedCountryData) {
                return '' + selectedCountryPlaceholder.replace(/[0-9]/g, 'X');
            },
            geoIpLookup: callback => {
                fetch("https://ipapi.co/json")
                    .then(res => res.json())
                    .then(data => callback(data.country_code))
                    .catch(() => callback("us"));
            },
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.0/js/utils.js" // just for 
        });


        $('input[name="telefon2"]').on("focus click countrychange", function (e, countryData) {

            var pl = $(this).attr('placeholder') + '';
            var res = pl.replace(/X/g, '9');
            if (res != 'undefined') {
                $(this).inputmask(res, { placeholder: "X", clearMaskOnLostFocus: true });
            }
        });

        $('input[name="telefon2"]').on("focusout", function (e, countryData) {
            var intlNumber = iti.getNumber();
            $('[name="telefon"]').val(intlNumber);
        });
        
    }

})