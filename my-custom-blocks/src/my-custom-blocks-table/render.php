<?php

 $rowCount = $attributes['rowCount'];
 $content = $attributes['content'];
 $textColor = $attributes['textColor'];
 $evenRowColor = $attributes['evenRowColor'];
 $oddRowColor = $attributes['oddRowColor'];

 $style = "color: ".$textColor.";";
 $style .= "--odd-table-row-bg-color: ".$oddRowColor.";";
 $style .= "--even-table-row-bg-color: ".$evenRowColor.";";

 //echo var_dump($content);
?>
<table <?php echo get_block_wrapper_attributes(array("style" => $style)); ?>>
	<?php
		for($i = 0; $i < count($content); $i++){
			?>
			<tr class =<?php echo ( $i > 0 ? ($i % 2 === 0 ? "even" : "odd") : "empty"); ?>>
			<?php
		//foreach($content as $row){
			foreach($content[$i]['cells'] as $item){
	?>
				<td>
					<?php echo $item; ?>
				</td>
	<?php
			}
			?>
			</tr>
			<?php
		}
	?>
		
	</table>