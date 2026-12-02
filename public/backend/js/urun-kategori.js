$('#product_type').change(function(){
    /* Fıstık */
    if(this.value=="fistik"){
      $('#fistik_kg').removeClass('d-none');
    } 
    else if(this.value=="tuzlu_fistik"){
        $('#tuzlu_fistik_kg').removeClass('d-none');
    }
    else if(this.value=="kabuklu_fistik"){
        $('#kabuklu_fistik_kg').removeClass('d-none');
    }
    else if(this.value=="antep_fistigi"){
        $('#antep_fistigi_kg').removeClass('d-none');
    }
    else if(this.value=="soslu_fistik"){
        $('#soslu_fistik_kg').removeClass('d-none');
    }
    else if(this.value=="kaplamali_fistik"){
        $('#kaplamali_fistik_kg').removeClass('d-none');
    }
    else if(this.value=="tofy_fistik"){
        $('#tofy_fistik_kg').removeClass('d-none');
    }
    else if(this.value=="amigo_fistik"){
        $('#amigo_fistik_kg').removeClass('d-none');
    }

    /* Leblebi */
    else if(this.value=="leblebi"){
        $('#leblebi_kg').removeClass('d-none');
    }
    else if(this.value=="beyaz_leblebi"){
        $('#beyaz_leblebi_kg').removeClass('d-none');
    }
    else if(this.value=="sari_leblebi"){
        $('#sari_leblebi_kg').removeClass('d-none');
    }
    else if(this.value=="citir_leblebi"){
        $('#citir_leblebi_kg').removeClass('d-none');
    }
    else if(this.value=="kaplamali_leblebi"){
        $('#kaplamali_leblebi_kg').removeClass('d-none');
    }
    else if(this.value=="tofy_leblebi"){
        $('#tofy_leblebi_kg').removeClass('d-none');
    }
    else if(this.value=="soslu_leblebi"){
        $('#soslu_leblebi_kg').removeClass('d-none');
    } 
    else if(this.value=="ham_leblebi"){
        $('#ham_leblebi_kg').removeClass('d-none');
    }
    else if(this.value=="tuzlu_leblebi"){
        $('#tuzlu_leblebi_kg').removeClass('d-none');
    }
    else if(this.value=="leblebi_sekeri"){
        $('#leblebi_sekeri_kg').removeClass('d-none');
    } 
    
    /* Çekirdek */
    else if(this.value=="ay_cekirdegi"){
        $('#ay_cekirdegi_kg').removeClass('d-none');
    }
    else if(this.value=="kabak_cekirdegi"){
        $('#kabak_cekirdegi_kg').removeClass('d-none');
    } 

    /* Badem */
    else if(this.value=="badem"){
        $('#badem_kg').removeClass('d-none');
    }
    else if(this.value=="kabuklu_badem"){
        $('#kabuklu_badem_kg').removeClass('d-none');
    }
    else if(this.value=="badem_sekeri"){
        $('#badem_sekeri_kg').removeClass('d-none');
    } 

    /* Fındık */
    else if(this.value=="findik"){
        $('#findik_kg').removeClass('d-none');
    }
    else if(this.value=="kabuklu_findik"){
        $('#kabuklu_findik_kg').removeClass('d-none');
    } 

    /* Diğer Ürünler */
    else if(this.value=="kaju"){
        $('#kaju_kg').removeClass('d-none');
    }
    else if(this.value=="misir"){
        $('#misir_kg').removeClass('d-none');
    }
    else if(this.value=="cips"){
        $('#cips_kg').removeClass('d-none');
    } 
    else if(this.value=="kahve"){
        $('#kahve_kg').removeClass('d-none');
    } 
    else if(this.value=="kakao"){
        $('#kakao_kg').removeClass('d-none');
    } 

    /* Else Bloğu */
    else{
      $('#fistik_kg').addClass('d-none');
      $('#tuzlu_fistik_kg').addClass('d-none');
      $('#kabuklu_fistik_kg').addClass('d-none');
      $('#antep_fistigi_kg').addClass('d-none');
      $('#soslu_fistik_kg').addClass('d-none');
      $('#kaplamali_fistik_kg').addClass('d-none');
      $('#tofy_fistik_kg').addClass('d-none');
      $('#amigo_fistik_kg').addClass('d-none');
      $('#leblebi_kg').addClass('d-none');
      $('#beyaz_leblebi_kg').addClass('d-none');
      $('#sari_leblebi_kg').addClass('d-none');
      $('#citir_leblebi_kg').addClass('d-none');
      $('#kaplamali_leblebi_kg').addClass('d-none');
      $('#soslu_leblebi_kg').addClass('d-none');
      $('#tofy_leblebi_kg').addClass('d-none');
      $('#ham_leblebi_kg').addClass('d-none');
      $('#leblebi_sekeri_kg').addClass('d-none');
      $('#tuzlu_leblebi_kg').addClass('d-none');
      $('#ay_cekirdegi_kg').addClass('d-none');
      $('#kabak_cekirdegi_kg').addClass('d-none');
      $('#badem_kg').addClass('d-none');
      $('#kabuklu_badem_kg').addClass('d-none');
      $('#badem_sekeri_kg').addClass('d-none');
      $('#kahve_kg').addClass('d-none');
      $('#kakao_kg').addClass('d-none');
      $('#cips_kg').addClass('d-none');
      $('#misir_kg').addClass('d-none');
      $('#kaju_kg').addClass('d-none');
      $('#findik_kg').addClass('d-none');
      $('#kabuklu_findik_kg').addClass('d-none');
    }
});