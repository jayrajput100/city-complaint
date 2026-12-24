<?php

$permission = get_session_permission();
// $permission=$this->permission;
$colorArr = [
    'grey', 'brown', 'purple', 'red', 'gold', 'blue-dirty',
    'magenta', 'green', 'pink-red', 'blue', 'orange-red',
    'aquamarine',
];

$this->load->helper('admin_menu');
$menu = get_menu();
//print_r($menu);
//exit();
$index = 0;

$slug = isset($this->data['slug']) ? $this->data['slug'] : false;
?>

<div class="mobile-menu-left-overlay"></div>

<nav class="side-menu">

	<ul class="side-menu-list">

		<?php 
        
		foreach ($menu as $key => $row): ?>

		<?php if (array_key_exists($row['slug'], $permission)): ?>

			<?php $index = $index > count($colorArr) ? 0 : $index;?>

			<?php $sub_module = $row['sub_module'];?>

			<?php
				$rowClass = $colorArr[$index++];
				$rowClass .= ($sub_module != '') ? ' with-sub' : '';
            ?>
			<li class="<?=$rowClass;?>" id="li-<?=$row['slug']?>">
				<?php if ($sub_module): ?>
					<span>
						<i class="<?=$row['icon']?>"></i>
						<span class="lbl"><?=$row['module_name']?></span>
					</span>
					<ul class="leftSubMenu">
						<?php foreach ($row['sub_module'] as $row1): ?>
						<?php if (array_key_exists($row1['slug'], $permission)): ?>
						<?php $row1Class = ($row1['slug'] == $slug) ? 'opened' : '';?>
						<li class="<?=$row1Class?>" id="li-<?=$row1['slug']?>">
						<a href="<?=$row1['slug']?>"><span class="lbl"><?=$row1['module_name']?></span></a>
						</li>
						<?php endif;?>
						<?php endforeach;?>
					</ul>
				<?php else: ?>
					<li>
						<a href="<?=$row['slug']?>">
							<i class="<?=$row['icon']?>"></i>
							<span class="lbl"><?=$row['module_name']?></span>
						</a>
					</li>
		        <?php endif;?>
		    </li>
		<?php endif;?>

		<?php endforeach;?>

	</ul>

</nav>
<!--.side-menu-->
