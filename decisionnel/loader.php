<!DOCTYPE html>
<html>
  <head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <script src="jquery-2.1.4.js"></script>
    <link rel="stylesheet" type="text/css" href="loader.css" />
  </head>
  <body>
  <?php sleep(5); ?>
  <div class="loader-wrapper">
      <span class="loader"><span class="loader-inner"></span></span> <img src="img/copak.png" />
    </div>

    <div class="content">
     
     
    </div>

   

    <script>
        $(window).on("load",function(){
          $(".loader-wrapper").fadeOut("slow");
        });
    </script>
  </body>
</html>