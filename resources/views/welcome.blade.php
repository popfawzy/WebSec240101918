<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap Test</title>
    <link href="public/css/bootstrap.min.css" rel="stylesheet">
    <script src="public/js/bootstrap.bundle.min.js"></script>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>

    <nav class="navbar navbar-expand-sm bg-light">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="./">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./even">Even Numbers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./prime">Prime Numbers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./multable">Multiplication Table</a>
        </li>
      </ul>
    </div>
  </nav>
  <div class="card m-4">
    <div class="card-body">
      Welcome to Home Page
    </div>
  </div>


  <div class="card m-4">
    <div class="card-header">Basic Web Page with Bootstrap</div>
    <div class="card-body">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Totam dignissimos ullam aliquam ipsam fugiat ratione ipsum error neque deserunt, rerum veritatis? Nisi labore perspiciatis eaque, assumenda eligendi necessitatibus recusandae cupiditate ipsa repudiandae consectetur. Accusamus earum quo, facere aspernatur possimus quis odit optio debitis doloremque sapiente, pariatur non laudantium, natus corporis.</div>
  </div>


<script>
  $(document).ready(function(){
  $("#btn1").click(function(){
    $("#btn2").show();
  });
  $("#btn2").click(function(){
    $("#ul1").append("<li>Hello</li>");
  });
});
</script>
<div class="card m-4">
  <div class="card-body">
    <button type="button" id="btn1" class="btn btn-primary" >Press Me</button>
    <button type="button" id="btn2" class="btn btn-success" style="display: none;" >Press Me Again</button>
    <ul id="ul1">
    </ul>
  </div>
</div>




</body>
</html>