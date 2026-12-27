<?php
/* Smarty version 4.5.5, created on 2026-12-16 11:38:49
  from 'app:invitationacceptInvitation.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6b227849c56de5_69756672',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '12f3061e7d483d8c90a6f67d770c11b36aa08493' => 
    array (
      0 => 'app:invitationacceptInvitation.tpl',
      1 => 1782879935,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6b227849c56de5_69756672 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
echo '<?php'; ?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_12324122706b227849c53a23_46334046', "page");
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layouts/backend.tpl");
}
/* {block "page"} */
class Block_12324122706b227849c53a23_46334046 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'page' => 
  array (
    0 => 'Block_12324122706b227849c53a23_46334046',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <accept-invitation-page
        :primary-locale="primaryLocale"
        :page-title="pageTitle"
        :page-title-description="pageTitleDescription"
        :steps="steps"
        :invitation-id="invitationId"
        :invitation-key="invitationKey"
    />
<?php
}
}
/* {/block "page"} */
}
