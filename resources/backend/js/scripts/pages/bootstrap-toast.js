/*- =========================================================================
File Name: bootstrap-toast.js
Description: This Page contains Icon toast and Progress bars.
--------------------------------------------------------------------------
  Item Name: Bit Dream IT Admin Theme Template
Version: 1.0.0
Author: BITDREAMIT
Author URL: https://www.bitdreamit.com
==========================================================================*/
// toast initialize
$('.toast-toggler').on('click', function () {
  $(this).next('.toast').prependTo('.toast-bs-container .toast-position').toast('show')
});
// for toast placement
$('.placement').on('click', function () {
  $('.toast-placement .toast').toast('show');
});

