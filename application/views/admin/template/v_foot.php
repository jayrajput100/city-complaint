
<?php $this->load->view('modals/admin_modals'); ?>

<script>
// OPEN SIDE MENU
var slug="<?=$this->uri->segment(1);?>";
$('.leftSubMenu #li-'+slug).parents('li.with-sub').addClass('opened');
</script>

</body>
</html>
