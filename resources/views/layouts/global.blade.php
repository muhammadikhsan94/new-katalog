<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-KATALOG</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet">

    <!--   Font Awesome -->
    <link rel="stylesheet" href="{{ asset('master_template/plugins/fontawesome-free/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('master_template/plugins/sweetalert2/sweetalert2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('build/assets/app.0e982a4e.css') }}" />

    <!-- Link     Swiper's CSS -->
    <link
      rel="stylesheet"
      href="{{ asset('css/swiper-bundle.min.css') }}"
    />
    @vite("resources/css/app.css")
    @stack('css')
  </head>
  <body class="bg-light">
    @include('components.navbar')
    @yield('content_home')
    @include('components.footer')
    @stack('js')
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
    <script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('master_template/plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('master_template/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('build/assets/app.3def9732.js') }}"></script>

    <script>
      // Product Quantity
      $('.quant    ity button').on('click', function (e) {
          e.preventDefault();
          var button = $(this);
          var oldValue = button.parent().parent().find('input').val();
          if (button.hasClass('btn-plus')) {
              var newVal = parseFloat(oldValue) + 1;
          } else {
              if (oldValue > 0) {
                  var newVal = parseFloat(oldValue) - 1;
              } else {
                  newVal = 0;
              }
          }
          button.parent().parent().find('input').val(newVal);
      });
    </script>
    <script>
        const wishlistAlertSuccess = (form) => {
            Swal.fire({
                icon: 'success',
                title: 'Yeay, success add item to wishlist!',
                showConfirmButton: false,
                timer: 2000
            });
            setTimeout(function() {
                form.submit();
            }, 2000);
            return false;
        };
        const wishlistAlertFailed = (form) => {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'You must login to add an item to wishlist!',
                showConfirmButton: true,
                timer: 2000
            });
            setTimeout(function() {
                form.submit();
            }, 2000);
            return false;
        };

      const cartAlert = (form) => {
        Swal.fire({
          icon: 'success',
          title: 'Yeay, success add product to cart!',
          showConfirmButton: false,
          timer: 2000
        });
        setTimeout(function() {
            form.submit();
        }, 2000);
        return false;
      };

    const authAlert = (form) => {
        Swal.fire({
            icon: 'error',
            title: 'Login first!',
            showConfirmButton: false,
            timer: 2000
        });
        setTimeout(function() {
            //
        }, 2000);
        return false;
    };
    </script>
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        // code...
        var elems = document.querySelectorAll(".placeholder");

        [].forEach.call(elems, function(el) {
            el.classList.remove("placeholder");
              el.classList.remove("placeholder-glow");
        });
      });
    </script>
    <script>
      function showHide(id) {
        var x = document.getElementById(id);
        if (x.type === "password") {
          x.type = "text";
        } else {
          x.type = "password";
        }
      }
    </script>
    <!-- Initialize Swiper -->
    <script>
      var swiper = new Swiper(".mySwiper", {
        autoplay: {
          delay: 2500,
          disableOnInteraction: false,
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
      });
    </script>
    <script>
      redirectTo = (url) => {
        document.location.href = url;
      }
    </script>
  </body>
</html>
