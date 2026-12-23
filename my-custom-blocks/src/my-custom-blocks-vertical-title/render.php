<?php

 $bgContentColor = $attributes['bgContentColor'];
 $shadowColor = $attributes['shadowColor'];

 $headerText = $attributes['headerText'];

 $style = "--bg-content-color: ".$bgContentColor.";";
 $style .= "--shadow-color: ".$shadowColor.";";
?>
<div <?php echo get_block_wrapper_attributes(array("style" => $style)); ?>>
    <h1 class="header"><?php echo $headerText; ?></h1>
        <div class="content">
            <?php echo do_blocks($content); ?>
    </div>
</div>