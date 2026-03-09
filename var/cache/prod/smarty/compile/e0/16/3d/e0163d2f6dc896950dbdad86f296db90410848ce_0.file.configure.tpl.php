<?php
/* Smarty version 4.3.4, created on 2026-03-04 11:41:27
  from 'C:\xampp\htdocs\prestashop\modules\payorc\views\templates\admin\configure.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.3.4',
  'unifunc' => 'content_69a7cd0f0fa281_79402018',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e0163d2f6dc896950dbdad86f296db90410848ce' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\modules\\payorc\\views\\templates\\admin\\configure.tpl',
      1 => 1771406552,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a7cd0f0fa281_79402018 (Smarty_Internal_Template $_smarty_tpl) {
echo '<script'; ?>
 type="text/javascript">
	$(document).ready(function() {
		$("input[name='PAYORC_MODES']").change(function(e) {
			$('#payorc_test_keys,#payorc_live_keys').toggle();
		});
		$("input[name='PAYORC_ALLOW_CARDS']").change(function(e) {
			if (this.value == 2)
				$('#payorcCheckoutOrder').fadeIn();
			else
				$('#payorcCheckoutOrder').hide();
		});
		$(".payorc-module-wrapper .list-group .list-group-item").click(function() {
			$(".list-group .list-group-item").removeClass("active");
			$(this).addClass("active");
			var ID = $(this).attr("id");
			$(".payorc-module-wrapper fieldset").removeClass("show");
			$(".payorc-module-wrapper fieldset." + ID).addClass("show");
		});
	});
<?php echo '</script'; ?>
>
<?php if ($_smarty_tpl->tpl_vars['success']->value) {?>
	<div class="conf confirmation alert alert-success"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Settings successfully saved','mod'=>'payorc'),$_smarty_tpl ) );?>
</div>
<?php }?>
<div class="tabs payorc-module-wrapper">
	<div class="sidebar navigation col-md-3 col-lg-3">
		<nav class="list-group categorieList">
			<a class="list-group-item active" id="payorc_post_order" href="javascript:void();"><i
				class="icon-filter tabcbpfw-icon"></i><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Transactions','mod'=>'payorc'),$_smarty_tpl ) );?>
</a>
			<a class="list-group-item" id="payorc_settings" href="javascript:void();"><i
					class="icon-power-off tabcbpfw-icon"></i><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'PayOrc Configuration','mod'=>'payorc'),$_smarty_tpl ) );?>

				<a class="list-group-item" id="order_statuses" href="javascript:void();"><i
						class="icon-filter tabcbpfw-icon"></i><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Order Statuses','mod'=>'payorc'),$_smarty_tpl ) );?>
</a>
				<a class="list-group-item" id="payorc_webhooks" href="javascript:void();"><i
						class="icon-question tabcbpfw-icon"></i><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Test Cards','mod'=>'payorc'),$_smarty_tpl ) );?>
</a>
				<br />
				<br />
		</nav>
	</div>
	<div class="panel content-wrap form-horizontal col-md-9 col-lg-9">
		<form method="post" action="">
			<div class="clear"></div>
			<fieldset class="payorc_post_order show">
				<h3 class="tab">&nbsp;&nbsp;<i class="icon-money"></i>&nbsp;
					<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Order Transactions','mod'=>'payorc'),$_smarty_tpl ) );?>

				</h3>
				<div class="table-responsive">
					<table class="table table-bordered table-striped">
						<thead class="payorc-table-header">
							<tr>
								<th>Sno</th>
								<th>Payorc Order ID</th>
								<th>Customer Email</th>
								<th>ID Order</th>
								<th>Transaction ID</th>
								<th>Paid Amount</th>
								<th>Status</th>
								<th>Response</th>
								<th>Date</th>
							</tr>
						</thead>
						<tbody class="payorc-table-body">
							<?php if ($_smarty_tpl->tpl_vars['transactions']->value['transactions']) {?>
								<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['transactions']->value['transactions'], 'transaction');
$_smarty_tpl->tpl_vars['transaction']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['transaction']->value) {
$_smarty_tpl->tpl_vars['transaction']->do_else = false;
?>
									<tr>
										<td><?php echo $_smarty_tpl->tpl_vars['transaction']->value['id_payorc'];?>
</td>
										<td><?php echo $_smarty_tpl->tpl_vars['transaction']->value['p_order_id'];?>
</td>
										<td><?php echo $_smarty_tpl->tpl_vars['transaction']->value['customer_email'];?>
</td>
										<td><?php echo $_smarty_tpl->tpl_vars['transaction']->value['id_order'];?>
</td>
										<td><?php echo $_smarty_tpl->tpl_vars['transaction']->value['transaction_id'];?>
</td>
										<td><?php echo $_smarty_tpl->tpl_vars['transaction']->value['paid_amount'];?>
</td>
										<td><?php echo $_smarty_tpl->tpl_vars['transaction']->value['status'];?>
</td>
										<td><?php echo $_smarty_tpl->tpl_vars['transaction']->value['response'];?>
</td>
										<td><?php echo $_smarty_tpl->tpl_vars['transaction']->value['date_add'];?>
</td>
									</tr>
								<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
							<?php } else { ?>
								<tr>
									<td colspan="9"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'No transactions found','mod'=>'payorc'),$_smarty_tpl ) );?>
</td>
								</tr>
							<?php }?>
						</tbody>
					</table>
				</div>
							</fieldset>
		</form>
		<form action="" method="post">
			<fieldset class="payorc_settings">
				<h3 class="tab"> &nbsp;&nbsp;<i class="icon-power-off"></i>&nbsp;<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'PayOrc Connection','mod'=>'payorc'),$_smarty_tpl ) );?>

				</h3>
				<div class="form-group">
					<label class="control-label col-lg-4" for="simple_product">
						<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Mode','mod'=>'payorc'),$_smarty_tpl ) );?>
:</label>
					<div class="col-lg-8">
						<span class="switch prestashop-switch fixed-width-lg">
							<input type="radio" name="PAYORC_MODES" id="PAYORC_MODES_1" value="1"
								<?php if (Configuration::get('PAYORC_MODES')) {?>checked="checked" <?php }?>>
							<label for="PAYORC_MODES_1">
								<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'LIVE','mod'=>'payorc'),$_smarty_tpl ) );?>
</label>
							<input type="radio" name="PAYORC_MODES" id="PAYORC_MODES_0" value="0"
								<?php if (!Configuration::get('PAYORC_MODES')) {?>checked="checked" <?php }?>>
							<label for="PAYORC_MODES_0">
								<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'TEST','mod'=>'payorc'),$_smarty_tpl ) );?>
</label>
							<a class="slide-button btn"></a>
						</span>
					</div>
				</div>
				<div <?php if (Configuration::get('PAYORC_MODES')) {?>style="display:none;" <?php }?> id="payorc_test_keys">
					<div class="form-group">
						<label class="control-label col-lg-4" for="simple_product">
							<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Merchant Key','mod'=>'payorc'),$_smarty_tpl ) );?>
:</label>
						<div class="col-lg-6">
							<input type="text" name="payorc_public_key_test"
								value="<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( Configuration::get('PAYORC_PUBLIC_KEY_TEST'),'htmlall','UTF-8' ));?>
" />
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-lg-4" for="simple_product">
							<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Merchant Secret','mod'=>'payorc'),$_smarty_tpl ) );?>
:</label>
						<div class="col-lg-6">
							<input type="password" name="payorc_private_key_test"
								value="<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( Configuration::get('PAYORC_PRIVATE_KEY_TEST'),'htmlall','UTF-8' ));?>
" />
						</div>
					</div>
				</div>
				<div <?php if (!Configuration::get('PAYORC_MODES')) {?>style="display:none;" <?php }?> id="payorc_live_keys">
					<div class="form-group">
						<label class="control-label col-lg-4" for="simple_product">
							<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Merchant Key','mod'=>'payorc'),$_smarty_tpl ) );?>
:</label>
						<div class="col-lg-6">
							<input type="text" name="payorc_public_key_live"
								value="<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( Configuration::get('PAYORC_PUBLIC_KEY_LIVE'),'htmlall','UTF-8' ));?>
" />
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-lg-4" for="simple_product">
							<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Merchant Secret','mod'=>'payorc'),$_smarty_tpl ) );?>
:</label>
						<div class="col-lg-6">
							<input type="password" name="payorc_private_key_live"
								value="<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( Configuration::get('PAYORC_PRIVATE_KEY_LIVE'),'htmlall','UTF-8' ));?>
" />
						</div>
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-lg-4" for="simple_product">
						<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Action:','mod'=>'payorc'),$_smarty_tpl ) );?>
</label>
					<div class="col-lg-8">
						<input type="radio" name="PAYORC_ACTION" id="ac_c" value="1"
							<?php if (Configuration::get('PAYORC_ACTION') == 1) {?> checked="checked" <?php }?> /> &nbsp;
						<label class="control-label" for="ac_c"
							title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Payment payment authentication.','mod'=>'payorc'),$_smarty_tpl ) );?>
"><b>
								<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'AUTH','mod'=>'payorc'),$_smarty_tpl ) );?>
</b></label>
						<input type="radio" name="PAYORC_ACTION" id="payorca_c" value="2"
							<?php if (Configuration::get('PAYORC_ACTION') == 2) {?> checked="checked" <?php }?> /> &nbsp;
						<label class="control-label" for="payorca_c"
							title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Payment option is openend in the new standalone page.','mod'=>'payorc'),$_smarty_tpl ) );?>
"><b>
								<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'SALE','mod'=>'payorc'),$_smarty_tpl ) );?>
</b></label>
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-lg-4" for="simple_product">
						<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Accept Payment via:','mod'=>'payorc'),$_smarty_tpl ) );?>
</label>
					<div class="col-lg-8">
						<input type="radio" name="PAYORC_ALLOW_CARDS" id="cc_c" value="1"
							<?php if (Configuration::get('PAYORC_ALLOW_CARDS') == 1) {?> checked="checked" <?php }?> /> &nbsp;
						<label class="control-label" for="cc_c"
							title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Payment option is opened in the iframe.','mod'=>'payorc'),$_smarty_tpl ) );?>
"><b>
								<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'PayOrc Embedded Solution','mod'=>'payorc'),$_smarty_tpl ) );?>
</b></label>
						<input type="radio" name="PAYORC_ALLOW_CARDS" id="payorc_c" value="2"
							<?php if (Configuration::get('PAYORC_ALLOW_CARDS') == 2) {?> checked="checked" <?php }?> /> &nbsp;
						<label class="control-label" for="payorc_c"
							title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Payment option is openend in the new standalone page.','mod'=>'payorc'),$_smarty_tpl ) );?>
"><b>
								<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'PayOrc Hosted Solution','mod'=>'payorc'),$_smarty_tpl ) );?>
</b></label>
					</div>
				</div>
				<div class="form-group">
					<label class="control-label col-lg-4" for="simple_product">
						<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Capture method (For AUTH only):','mod'=>'payorc'),$_smarty_tpl ) );?>
</label>
					<div class="col-lg-8">
						<input type="radio" name="PAYORC_CAPTURE_MODE" id="payorc_cm" value="1"
							<?php if (Configuration::get('PAYORC_CAPTURE_MODE') == 1) {?> checked="checked" <?php }?> /> &nbsp;
						<label class="control-label" for="payorc_cm"
							title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Capture payment manually.','mod'=>'payorc'),$_smarty_tpl ) );?>
"><b>
								<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'MANUAL','mod'=>'payorc'),$_smarty_tpl ) );?>
</b></label>
						<input type="radio" name="PAYORC_CAPTURE_MODE" id="payorc_ccm" value="2"
							<?php if (Configuration::get('PAYORC_CAPTURE_MODE') == 2) {?> checked="checked" <?php }?> /> &nbsp;
						<label class="control-label" for="payorc_ccm"
							title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Capture payment automatically.','mod'=>'payorc'),$_smarty_tpl ) );?>
"><b>
								<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'AUTOMATIC','mod'=>'payorc'),$_smarty_tpl ) );?>
</b></label>
					</div>
				</div>
				<div class="panel-footer">
					<button type="submit" name="SubmitPayOrc" class="btn btn-default pull-right"><i
							class="process-icon-save"></i> <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Save','mod'=>'payorc'),$_smarty_tpl ) );?>
</button>
				</div>
			</fieldset>
		</form>
		<form method="post" action="">
			<fieldset class="order_statuses">
				<h3 class="tab">&nbsp;&nbsp;<i class="icon-filter"></i>&nbsp;<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Order Statuses','mod'=>'payorc'),$_smarty_tpl ) );?>
</h3>
				<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['statuses_options']->value, 'status_options');
$_smarty_tpl->tpl_vars['status_options']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['status_options']->value) {
$_smarty_tpl->tpl_vars['status_options']->do_else = false;
?>
					<div class="form-group">
						<label class="control-label col-lg-6"
							for="simple_product"><?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['status_options']->value['label'],'htmlall','UTF-8' ));?>
</label>
						<div class="col-lg-5">
							<select name="<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['status_options']->value['name'],'htmlall','UTF-8' ));?>
" style="width:auto">
		                            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['statuses']->value, 'status');
$_smarty_tpl->tpl_vars['status']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['status']->value) {
$_smarty_tpl->tpl_vars['status']->do_else = false;
?>
			                            <option value="<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['status']->value['id_order_state'],'htmlall','UTF-8' ));?>
" <?php if ($_smarty_tpl->tpl_vars['status']->value['id_order_state'] == $_smarty_tpl->tpl_vars['status_options']->value['current_value']) {?> selected="selected" <?php }?>>
			                                <?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['status']->value['name'],'htmlall','UTF-8' ));?>

										</option>

								<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
		                        </select>
							</div>
						</div>
					<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
					<div class="panel-footer">
						<button type="submit" name="SubmitOrderStatuses" class="btn btn-default pull-right"><i
								class="process-icon-save"></i> <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Save','mod'=>'payorc'),$_smarty_tpl ) );?>
</button>
					</div>
				</fieldset>
			</form>
			<form method="post" action="">
				<div class="clear"></div>
				<fieldset class="payorc_webhooks">
					<h3 class="tab">&nbsp;&nbsp;<i class="icon-money"></i>&nbsp;
						<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Card numbers for testing','mod'=>'payorc'),$_smarty_tpl ) );?>

					</h3>
					<table cellspacing="0" cellpadding="0" class="payorc-cc-numbers" width="100%">
						<thead>
							<tr>
								<th>
									<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Number','mod'=>'payorc'),$_smarty_tpl ) );?>

								</th>
								<th>
									<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Card type','mod'=>'payorc'),$_smarty_tpl ) );?>

								</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td class="number">Cards Payment</td>
								<td><code>Expiration Date - 01/30</code> && <code>CVV - 123</code></td>
							</tr>
							<tr>
								<td class="number"><code>4012 0010 3714 1112</code></td>
								<td>Visa</td>
							</tr>
							<tr>
								<td class="number"><code>4012 0010 3716 7778</code></td>
								<td>Visa (3D-Secure authentication required)</td>
							</tr>
							<tr>
								<td class="number"><code>5168 4412 2363 0339</code></td>
								<td>MasterCard (3D-Secure authentication required)</td>
							</tr>
							<tr>
								<td class="number"><code>5457 2100 0100 0019</code></td>
								<td>MasterCard</td>
							</tr>
						</tbody>
					</table>
					<br />
					<br />
				</fieldset>
			</form>
		</div>
	</div><?php }
}
