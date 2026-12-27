<?php
/* Smarty version 4.5.5, created on 2026-12-14 13:14:20
  from 'app:controllersgridusersreviewerreadReview.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6b1febace88265_29300867',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '650d81d71f26364850440139060a1dbf0ce5c1a6' => 
    array (
      0 => 'app:controllersgridusersreviewerreadReview.tpl',
      1 => 1782879296,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
    'app:reviewer/review/reviewerRecommendations.tpl' => 1,
    'core:controllers/grid/users/reviewer/readReview.tpl' => 1,
  ),
),false)) {
function content_6b1febace88265_29300867 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->smarty->ext->_capture->open($_smarty_tpl, 'default', "reviewerRecommendations", null);?>
	<?php $_smarty_tpl->_subTemplateRender("app:reviewer/review/reviewerRecommendations.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('description'=>"reviewer.article.selectRecommendation.byEditor",'required'=>false), 0, false);
$_smarty_tpl->smarty->ext->_capture->close($_smarty_tpl);?>

<?php echo '<script'; ?>
 type="text/javascript">
	$(function() {
		// Attach the form handler.
		$('#readReviewForm').pkpHandler('$.pkp.controllers.form.AjaxFormHandler');
	});
<?php echo '</script'; ?>
>

<?php $_smarty_tpl->_subTemplateRender("core:controllers/grid/users/reviewer/readReview.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
