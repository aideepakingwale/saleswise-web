<!DOCTYPE html>
<html>
<?php $this->load->view('public/themes/layout/headnew'); ?>

  <body class="app sidebar-mini rtl"  data-spy="scroll" data-target=".header" data-offset="50">
  	
<?php $this->load->view('public/themes/layout/headernew'); ?>

<?php $this->load->view('public/themes/layout/main_view',$data); ?>

<?php $this->load->view('public/themes/layout/footer'); ?>
</div>
</body>
</html>