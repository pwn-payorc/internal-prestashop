<?php
/* Smarty version 4.3.4, created on 2026-03-02 16:44:41
  from 'C:\xampp\htdocs\prestashop\modules\payorc\views\templates\hook\payment_vars.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69a57121d590b2_59108096',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c8edf54934764a317dc965472ed3ee53f147261e' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\modules\\payorc\\views\\templates\\hook\\payment_vars.tpl',
      1 => 1771406552,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a57121d590b2_59108096 (Smarty_Internal_Template $_smarty_tpl) {
?>
<div id="payorc-translations">
    <span id="payorc-missing"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'There is no card on a customer that is being charged.','mod'=>'payorc'),$_smarty_tpl ) );?>
</span>
    <span id="payorc-processing_error"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'An error occurred while processing the card.','mod'=>'payorc'),$_smarty_tpl ) );?>
</span>
    <span id="payorc-payment_method_not_available"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'The payment method is currently not available. Please use another payment method to proceed.','mod'=>'payorc'),$_smarty_tpl ) );?>
</span>
    <span id="payorc-rate_limit"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'An error occurred due to requests hitting the API too quickly. Please let us know if you\'re consistently running into this error.','mod'=>'payorc'),$_smarty_tpl ) );?>
</span>
    <span id="payorc-3d_declined"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'The card doesn\'t support 3DS.','mod'=>'payorc'),$_smarty_tpl ) );?>
</span>
    <span id="payorc-3d_required"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'3D Secure is required to process the payment.','mod'=>'payorc'),$_smarty_tpl ) );?>
</span>
    <span id="payorc-no_api_key"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'There\'s an error with your API keys. If you\'re the administrator of this website, please go on the "Connection" tab of your plugin.','mod'=>'payorc'),$_smarty_tpl ) );?>
</span>
    <span id="payorc-timeout"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Request timed out, please try again..','mod'=>'payorc'),$_smarty_tpl ) );?>
</span>
    <span id="payorc-please-fix"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Please fix it and submit your payment again.','mod'=>'payorc'),$_smarty_tpl ) );?>
</span>
</div>
<div id="payorc-ajax-loader-redirect"><div class="spinner-border"></div> <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Do not press BACK or REFRESH while processing...','mod'=>'payorc'),$_smarty_tpl ) );?>
</div>      
<div id="modal-payorc-error" class="modal" style="display: none">
    <button type="button" class="close" data-dismiss="modal">&times;</button>
    <p class="payorc-payment-europe-errors"></p>
</div>
<div id="payorc-modal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <div id="payorc-loader"><img src="<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['baseDir']->value, ENT_QUOTES, 'UTF-8');?>
modules/payorc/views/img/spinner-loader.gif" width="60px" height="60px"></div>
    <iframe id="pay_link" src="" style="height:85vh;width: 100%;border: none;border-radius: 10px;"></iframe> 
  </div>
</div>
<?php echo '<script'; ?>
 type="text/javascript">
  var mode = <?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['PAYORC_MODES']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
;
  var ps_cart_id = "<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['ps_cart_id']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
";
  var logo_url = "<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['logo_url']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
";
  var shop_name = "<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( Configuration::get('PS_SHOP_NAME'),'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
";
  var lang_iso_code = "<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['lang_iso_code']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
";
  var amount_ttl = <?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['amount_ttl']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
;
  var order_items = <?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['order_items']->value ));?>
;
  var baseDir = "<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['baseDir']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
";
  var customer_details = "<?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['customer_details']->value, ENT_QUOTES, 'UTF-8');?>
";
  var billing_address = <?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['billing_address']->value ));?>
;
  var ship_address = <?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['ship_address']->value ));?>
;
  var module_dir = "<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['module_dir']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
";
  var payorc_allow_cards = <?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['payorc_allow_cards']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
;
  var payorc_action = <?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['payorc_action']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
;
  var payorc_capture_method = <?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['payorc_capture_method']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
;
  var validation_url = "<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['order_validation_url']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
";
  var cancel_url = "<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['order_cancel_url']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
";
  var payorc_error = "<?php echo htmlspecialchars((string) call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['payorc_error']->value,'htmlall','UTF-8' )), ENT_QUOTES, 'UTF-8');?>
";
  var payorc_error_msg = "<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'An error occured during transaction. Please try again or contact us','mod'=>'payorc'),$_smarty_tpl ) );?>
";
  var ajax_payment = "<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['ajax_payment']->value ));?>
";
  var confirm_unload_msg = "<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'If you leave now, the transaction may not finalize. Are you sure?','mod'=>'payorc'),$_smarty_tpl ) );?>
";
<?php echo '</script'; ?>
><?php }
}
