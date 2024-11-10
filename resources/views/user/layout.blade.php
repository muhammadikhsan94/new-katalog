<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-KATALOG</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('master_template/plugins/fontawesome-free/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('master_template/plugins/sweetalert2/sweetalert2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('build/assets/app.0e982a4e.css') }}" />

    @vite("resources/css/app.css")
  </head>
  <body class="bg-light">
    @include('components.navbar')
    @yield('content.user')
    @include('components.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
    <script src="{{ asset('js/feather.min.js') }}" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script>
    <script src="{{ asset('master_template/plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('master_template/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('build/assets/app.3def9732.js') }}"></script>
    <script src="{{ asset('master_template/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('master_template/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
    @stack('js')
    <script>
      const pathname = location.pathname.split('/')[1];
      switch(pathname) {
        case 'wishlist':
          $('#wishlist').addClass('text-warning');
          break;
        case 'cart':
          $('#cart').addClass('text-warning');
          break;
        case 'orders':
          $('#orders').addClass('text-warning');
          break;
        default:
          break;
        }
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
      // Product Quantity
      $('.quantity button').on('click', function () {
          // e.preventDefault();
          var button = $(this);
          var oldValue = button.parent().parent().find('input').val();
          if (button.hasClass('btn-plus')) {
              var newVal = parseFloat(oldValue) + 1;
          } else if (button.hasClass('btn-minus')) {
              var newVal = parseFloat(oldValue) - 1;
          }
          button.parent().parent().find('input').val(newVal);
        }
      );
    </script>
    <script>
      const cartAlert = (form) => {
        Swal.fire({
          icon: 'success',
          title: 'Yeay, success checkout.!',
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
      const createAlert = () => {
        Swal.fire({
          icon: 'success',
          title: 'Your work has been saved',
          showConfirmButton: false,
          timer: 2000
        })
      };
      const deleteAlert = (url) => {
        Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#28a745',
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            Swal.fire(
              'Deleted!',
              'Your file has been deleted.',
              'success'
            ).then((result) => {
              window.location.href = url;
            })
          }
        });
      };

      const failedAlert = () => {
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: 'Can\'t delete items that have been purchased before',
        });
      };
    </script>
    <script>
      redirectTo = (url) => {
        document.location.href = url;
      }
    </script>
    <script>
      /* globals Chart:false, feather:false */
      (() => {
        'use strict'
        feather.replace({ 'aria-hidden': 'true' })
      })()
    </script>
  </body>
</html>
