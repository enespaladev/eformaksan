<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>CodePen - Material Design vanilla javascript tabs</title>
<link rel="stylesheet" href="{{asset('backend/css/tab.css')}}">

</head>
<body>
<!-- partial:index.partial.html -->
<div class="material-tabs">

  <div class="tabbed-section__selector">
    <a class="tabbed-section__selector-tab-1 active" href="#">Tab 1</a>
    <a class="tabbed-section__selector-tab-2" href="#">Tab 2</a>
    <a class="tabbed-section__selector-tab-3" href="#">Tab 3</a>
    <a class="tabbed-section__selector-tab-4" href="#">Tab 4</a>
    <span class="tabbed-section__highlighter"></span>
  </div>


  <div class="tabbed-section-1 visible">
    TEST1
  </div>

  <div class="tabbed-section-2 hidden">
    TEST2
  </div>

  <div class="tabbed-section-3 hidden">
    TEST3
  </div>

  <div class="tabbed-section-4 hidden">
    TEST4
  </div>

</div>
<!-- partial -->
<script  src="{{asset('backend/js/tab.js')}}"></script>

</body>
</html>
