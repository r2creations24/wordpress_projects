<?php

 $bgColor = $attributes['bgColor'];

 $style = "--bg-color: ".$bgColor.";";
echo var_dump($attributes);
?>
<p <?php echo get_block_wrapper_attributes(array("style" => $style)); ?>>
    Hello from Render.PHP.....excited?!?
</p>
<img src="<?php echo $attributes['img'][0]['url']; ?>" />