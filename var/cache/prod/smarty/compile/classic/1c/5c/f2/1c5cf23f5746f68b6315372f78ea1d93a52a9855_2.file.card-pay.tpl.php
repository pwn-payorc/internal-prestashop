<?php
/* Smarty version 4.3.4, created on 2026-03-02 16:44:49
  from 'C:\xampp\htdocs\prestashop\modules\payorc\views\templates\hook\card-pay.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69a571292ede48_87329609',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1c5cf23f5746f68b6315372f78ea1d93a52a9855' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\modules\\payorc\\views\\templates\\hook\\card-pay.tpl',
      1 => 1771406552,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a571292ede48_87329609 (Smarty_Internal_Template $_smarty_tpl) {
?>
<div class="payment_module payorc-payment-17" <?php if (Configuration::get('PAYORC_MODES')) {?> style="display: none;" <?php }?>>
<?php if (!Configuration::get('PAYORC_MODES')) {?>
    <div class="alert alert-info">Please use below test card info in test mode:<br> 
    <strong>4012 0010 3714 1112</strong> (for success payment)<br>
    <strong>4012 0010 3716 7778</strong> (3D Secure authentication) <br>
    You can use any expiry date as 01/30 and CVC code as 123 for card.</div>
<?php }?>
<div id="payment-success" class="success alert alert-success" style="display:none"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Payment successful! Creating your order now...','mod'=>'payorc'),$_smarty_tpl ) );?>
</div>
<div id="checkout-success" class="success alert alert-success" style="display:none"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Payment token created, redirecting to PayOrc Checkout...','mod'=>'payorc'),$_smarty_tpl ) );?>
</div>
<div id="payorc-ajax-loader"><div class="spinner-border"></div> <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Do not press BACK or REFRESH while processing...','mod'=>'payorc'),$_smarty_tpl ) );?>
</div>

<form action="" method="post" id="payorc-payment-form" style="display: none;">
    <input type="hidden" name="selected_pm" id="selected_pm" value="1" />
    <div id="card-errors" role="alert"></div>
</form>

</div><?php }
}
