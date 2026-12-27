<?php
/* Smarty version 4.5.5, created on 2026-12-14 12:51:25
  from 'app:submissionreviewreviewersuggestions.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6b1fe64da451f0_39575875',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '52016351e9aebd5a3f8d129b021f67bb0e3c6d20' => 
    array (
      0 => 'app:submissionreviewreviewersuggestions.tpl',
      1 => 1782879935,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6b1fe64da451f0_39575875 (Smarty_Internal_Template $_smarty_tpl) {
?>
<div class="submissionWizard__reviewPanel">
    <div class="submissionWizard__reviewPanel__header">
        <h3 id="review<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['step']->value['id'] ));?>
">
            <?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['step']->value['reviewName'] ));?>

        </h3>
        <pkp-button
            aria-describedby="review<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['step']->value['id'] ));?>
"
            class="submissionWizard__reviewPanel__edit"
            @click="openStep('<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['step']->value['id'] ));?>
')"
        >
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"common.edit"),$_smarty_tpl ) );?>

        </pkp-button>
    </div>

    <div
        class="
            submissionWizard__reviewPanel__body
            submissionWizard__reviewPanel__body--<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['step']->value['id'] ));?>

        "
    >
        <notification
            v-if="!submission.reviewerSuggestions?.length ?? 0"
            type="warning"
            class="submissionWizard__reviewEmptyWarning"
        >
            <icon icon="exclamation-triangle" :inline="true"></icon>
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"submission.wizard.noReviewerSuggestions"),$_smarty_tpl ) );?>

        </notification>
        <ul v-else>
            <li
                v-for="(error, i) in errors.reviewerSuggestions"
                :key="i"
            >
                <notification type="warning">
                    <icon icon="exclamation-triangle" :inline="true"></icon>
                    {{ error }}
                </notification>
            </li>
            <li
                v-for="reviewerSuggestion in submission.reviewerSuggestions"
                :key="reviewerSuggestion.id"
                class="submissionWizard__reviewPanel__item"
            >
                <h4 class="submissionWizard__reviewPanel__item__header">
                    {{ localize(reviewerSuggestion.fullName) }}
                </h4>

                <div class="submissionWizard__reviewPanel__item__value">
                    <h5> {{ reviewerSuggestion.email }} </h5>
                </div>

                <div class="submissionWizard__reviewPanel__item__value">
                    <h5> {{ localize(reviewerSuggestion.affiliation) }} </h5>
                </div>
            </li>
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['call_hook'][0], array( array('name'=>"Template::SubmissionWizard::Section::Review::ReviewerSuggestions",'submission'=>$_smarty_tpl->tpl_vars['submission']->value,'step'=>$_smarty_tpl->tpl_vars['step']->value['id']),$_smarty_tpl ) );?>

        </ul>
    </div>
</div>
<?php }
}
