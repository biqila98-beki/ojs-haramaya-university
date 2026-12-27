<?php
/* Smarty version 4.5.5, created on 2026-12-14 12:51:24
  from 'app:submissionreviewpublicationfield.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6b1fe64c60e081_79467019',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '19badbcbf051aaab3329a528adccb2f80197c35c' => 
    array (
      0 => 'app:submissionreviewpublicationfield.tpl',
      1 => 1782879935,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6b1fe64c60e081_79467019 (Smarty_Internal_Template $_smarty_tpl) {
if ($_smarty_tpl->tpl_vars['inLocale']->value) {?>
    <?php $_smarty_tpl->_assignInScope('localizedProp', ((($_smarty_tpl->tpl_vars['prop']->value).("['")).($_smarty_tpl->tpl_vars['inLocale']->value)).("']"));
} else { ?>
    <?php $_smarty_tpl->_assignInScope('localizedProp', $_smarty_tpl->tpl_vars['prop']->value);
}?>

<div class="submissionWizard__reviewPanel__item">
    <template v-if="errors.<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['prop']->value ));?>
 && errors.<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['localizedProp']->value ));?>
">
        <notification
            v-for="(error, i) in errors.<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['localizedProp']->value ));?>
"
            :key="i"
            type="warning"
        >
            <icon icon="Error" class="h-5 w-5"></icon>
            {{ error }}
        </notification>
    </template>
    <h4 class="submissionWizard__reviewPanel__item__header">
        <?php echo $_smarty_tpl->tpl_vars['name']->value;?>

    </h4>
    <div
        class="submissionWizard__reviewPanel__item__value semantic-defaults"
        <?php if ($_smarty_tpl->tpl_vars['type']->value === 'html') {?>
            v-strip-unsafe-html="publication.<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['localizedProp']->value ));?>

                ? publication.<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['localizedProp']->value ));?>

                : '<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"common.noneProvided"),$_smarty_tpl ) );?>
'"
        <?php }?>
    >
        <?php if ($_smarty_tpl->tpl_vars['type']->value === 'array') {?>
            <template v-if="publication.<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['localizedProp']->value ));?>
 && publication.<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['localizedProp']->value ));?>
.length">
                <?php if ($_smarty_tpl->tpl_vars['dataField']->value) {?>
                    {{
                        publication.<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['localizedProp']->value ));?>

                            .map(item => item['<?php echo $_smarty_tpl->tpl_vars['dataField']->value;?>
'])
                            .join(t('common.commaListSeparator'))
                    }}
               <?php } else { ?>
                   {{
                       publication.<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['localizedProp']->value ));?>

                           .join(t('common.commaListSeparator'))
                   }}
               <?php }?>
            </template>
            <template v-else>
                <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"common.noneProvided"),$_smarty_tpl ) );?>

            </template>
        <?php } elseif ($_smarty_tpl->tpl_vars['type']->value === 'html') {?>
                    <?php } else { ?>
            <template v-if="publication.<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['localizedProp']->value ));?>
">
                {{ publication.<?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['localizedProp']->value ));?>
 }}
            </template>
            <template v-else>
                <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"common.noneProvided"),$_smarty_tpl ) );?>

            </template>
        <?php }?>
    </div>
</div>
<?php }
}
