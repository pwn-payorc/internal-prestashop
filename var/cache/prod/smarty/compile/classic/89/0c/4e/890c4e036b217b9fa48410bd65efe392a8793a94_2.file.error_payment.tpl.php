<?php
/* Smarty version 4.3.4, created on 2026-03-02 17:39:58
  from 'C:\xampp\htdocs\prestashop\modules\payorc\views\templates\hook\error_payment.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69a57e160847f7_41246348',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '890c4e036b217b9fa48410bd65efe392a8793a94' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\modules\\payorc\\views\\templates\\hook\\error_payment.tpl',
      1 => 1771406552,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a57e160847f7_41246348 (Smarty_Internal_Template $_smarty_tpl) {
?>
<div>
    <p style="color:red;"><?php echo htmlspecialchars((string) $_smarty_tpl->tpl_vars['error']->value, ENT_QUOTES, 'UTF-8');?>
</p>
</div><?php }
}
