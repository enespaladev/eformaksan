var c_id = document.getElementById("cat_id").value;

  if(c_id == "1"){
    $('#id1').removeClass('d-none');
  }
  else if(c_id == "2"){
    $('#id2').removeClass('d-none');
  }
  else if(c_id == "3"){
    $('#id3').removeClass('d-none');
  }
  else if(c_id == "4"){
    $('#id4').removeClass('d-none');
  }
  else if(c_id == "5"){
    $('#id5').removeClass('d-none');
  }
  else if(c_id == "6"){
    $('#id6').removeClass('d-none');
  }
  else if(c_id == "7"){
    $('#id7').removeClass('d-none');
  }
  else if(c_id == "8") {
    $('#id8').removeClass('d-none');
  }
  else {
      $('#id1').addClass('d-none');
      $('#id2').addClass('d-none');
      $('#id3').addClass('d-none');
      $('#id4').addClass('d-none');
      $('#id5').addClass('d-none');
      $('#id6').addClass('d-none');
      $('#id7').addClass('d-none');
      $('#id8').addClass('d-none');
  }

  $('#cat_id').change(function(){
    if(this.value=="1"){
      $('#id1').removeClass('d-none');
      $('#id2').addClass('d-none');
      $('#id3').addClass('d-none');
      $('#id4').addClass('d-none');
      $('#id5').addClass('d-none');
      $('#id6').addClass('d-none');
      $('#id7').addClass('d-none');
      $('#id8').addClass('d-none');
    }
    else if(this.value=="2"){
      $('#id2').removeClass('d-none');
      $('#id1').addClass('d-none');
      $('#id3').addClass('d-none');
      $('#id4').addClass('d-none');
      $('#id5').addClass('d-none');
      $('#id6').addClass('d-none');
      $('#id7').addClass('d-none');
      $('#id8').addClass('d-none');
    }
    else if(this.value=="3"){
      $('#id3').removeClass('d-none');
      $('#id1').addClass('d-none');
      $('#id2').addClass('d-none');
      $('#id4').addClass('d-none');
      $('#id5').addClass('d-none');
      $('#id6').addClass('d-none');
      $('#id7').addClass('d-none');
      $('#id8').addClass('d-none');
    }
    else if(this.value=="4"){
      $('#id4').removeClass('d-none');
      $('#id1').addClass('d-none');
      $('#id2').addClass('d-none');
      $('#id3').addClass('d-none');
      $('#id5').addClass('d-none');
      $('#id6').addClass('d-none');
      $('#id7').addClass('d-none');
      $('#id8').addClass('d-none');
    }
    else if(this.value=="5"){
      $('#id5').removeClass('d-none');
      $('#id1').addClass('d-none');
      $('#id2').addClass('d-none');
      $('#id3').addClass('d-none');
      $('#id4').addClass('d-none');
      $('#id6').addClass('d-none');
      $('#id7').addClass('d-none');
      $('#id8').addClass('d-none');
    }
    else if(this.value=="6"){
      $('#id6').removeClass('d-none');
      $('#id1').addClass('d-none');
      $('#id2').addClass('d-none');
      $('#id3').addClass('d-none');
      $('#id4').addClass('d-none');
      $('#id5').addClass('d-none');
      $('#id7').addClass('d-none');
      $('#id8').addClass('d-none');
    }
    else if(this.value=="7"){
      $('#id7').removeClass('d-none');
      $('#id1').addClass('d-none');
      $('#id2').addClass('d-none');
      $('#id3').addClass('d-none');
      $('#id4').addClass('d-none');
      $('#id5').addClass('d-none');
      $('#id6').addClass('d-none');
      $('#id8').addClass('d-none');
    }
    else if(this.value=="8"){
      $('#id8').removeClass('d-none');
      $('#id1').addClass('d-none');
      $('#id2').addClass('d-none');
      $('#id3').addClass('d-none');
      $('#id4').addClass('d-none');
      $('#id5').addClass('d-none');
      $('#id6').addClass('d-none');
      $('#id7').addClass('d-none');
    }
    else{
      $('#id1').addClass('d-none');
      $('#id2').addClass('d-none');
      $('#id3').addClass('d-none');
      $('#id4').addClass('d-none');
      $('#id5').addClass('d-none');
      $('#id6').addClass('d-none');
      $('#id7').addClass('d-none');
      $('#id8').addClass('d-none');
    }
  })