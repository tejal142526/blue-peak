
$(document).ready(function() {

  $('.preloader').fadeOut();

  // const input = document.querySelector("#phone");

  // Initialize intlTelInput plugin
  // const iti = window.intlTelInput(input, {
  //     separateDialCode: true,
  //     initialCountry:'in'
  // });

  $("select").change(function () {
    if($(this).val() == "0") $(this).addClass("empty");
    else $(this).removeClass("empty")
  });
  $("select").change();
});

