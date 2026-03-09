<?php
/* Smarty version 4.3.4, created on 2026-02-26 18:24:54
  from 'C:\xampp\htdocs\prestashop\admin123\themes\default\template\content.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69a0429e0bb280_82891820',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9146b9c6c321928d5e783d36b18cd5f77bc0a2c6' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\admin123\\themes\\default\\template\\content.tpl',
      1 => 1772001408,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a0429e0bb280_82891820 (Smarty_Internal_Template $_smarty_tpl) {
?><div id="ajax_confirmation" class="alert alert-success hide"></div>
<div id="ajaxBox" style="display:none"></div>
<div id="content-message-box"></div>

<?php if ((isset($_smarty_tpl->tpl_vars['content']->value))) {?>
	<?php echo $_smarty_tpl->tpl_vars['content']->value;?>

<?php }
}
}
