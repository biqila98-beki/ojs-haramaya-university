<?php
/* Smarty version 4.5.5, created on 2026-12-16 10:06:32
  from 'app:invitationuserInvitation.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6b2262a8952673_15185217',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ebbd86ec08b0ce5ec1e2de505821a1fa8d233e37' => 
    array (
      0 => 'app:invitationuserInvitation.tpl',
      1 => 1782879935,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6b2262a8952673_15185217 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
echo '<?php'; ?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_18025907636b2262a8950473_18248666', "page");
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layouts/backend.tpl");
}
/* {block "page"} */
class Block_18025907636b2262a8950473_18248666 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'page' => 
  array (
    0 => 'Block_18025907636b2262a8950473_18248666',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <user-invitation-page
        :primary-locale="primaryLocale"
        :email-templates-api-url="emailTemplatesApiUrl"
        :page-title="pageTitle"
        :page-title-description="pageTitleDescription"
        :invitation-payload="invitationPayload"
        :invitation-type="invitationType"
        :invitation-mode="invitationMode"
        :steps="steps"
        :invitation-user-data="invitationUserData"
    />
<?php
}
}
/* {/block "page"} */
}
