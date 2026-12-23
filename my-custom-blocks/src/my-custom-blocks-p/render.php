<?php

 $bgColor = $attributes['bgColor'];

 $style = "--bg-color: ".$bgColor.";";
?>
<p <?php echo get_block_wrapper_attributes(array("style" => $style)); ?>>
    Hello from Render.PHP.....excited?!?
</p>
