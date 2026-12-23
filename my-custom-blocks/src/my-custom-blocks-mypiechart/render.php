<?php

 $bgColor = $attributes['bgColor'];
 $data = $attributes['list'];
 $title = $attributes['title'];

 $style = "--bg-color: ".$bgColor.";";
?>

<div <?php echo get_block_wrapper_attributes(array("style" => $style)); ?>>
    <div><h1 class="header"><?php echo $title; ?></h1></div>
        <div class="center">
            <canvas id="piechartTest" width="450px" height="450px" ></canvas>
            <ul id="list">
                <li><span> _ </span>One</li>
                <li><span> _ </span>Two</li>
                <li><span> _ </span>Three</li>
            </ul>
        </div>
</div>
<script>

    var centerDiv = document.getElementsByClassName("center")[0];
    var piechart = document.getElementById("piechartTest");
    var list = document.getElementById("list");
    var data = <?php echo json_encode($data); ?>;
    var myPieChart = new MyPieChart(
        centerDiv, 
        piechart, 
        list,
        data
    );

    myPieChart.init();
 
</script>
