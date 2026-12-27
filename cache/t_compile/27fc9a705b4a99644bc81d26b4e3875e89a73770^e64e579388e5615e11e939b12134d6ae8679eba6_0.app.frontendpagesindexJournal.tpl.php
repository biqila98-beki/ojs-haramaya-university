<?php
/* Smarty version 4.5.5, created on 2026-12-08 07:31:19
  from 'app:frontendpagesindexJournal.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6b17b2472b4c63_62295337',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e64e579388e5615e11e939b12134d6ae8679eba6' => 
    array (
      0 => 'app:frontendpagesindexJournal.tpl',
      1 => 1796714394,
      2 => 'app',
    ),
  ),
  'includes' => 
  array (
    'app:frontend/components/header.tpl' => 1,
    'app:frontend/components/highlights.tpl' => 1,
    'app:frontend/objects/announcements_list.tpl' => 1,
    'app:frontend/objects/issue_toc.tpl' => 1,
    'app:frontend/components/footer.tpl' => 1,
  ),
),false)) {
function content_6b17b2472b4c63_62295337 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_subTemplateRender("app:frontend/components/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('pageTitleTranslated'=>$_smarty_tpl->tpl_vars['currentJournal']->value->getLocalizedName()), 0, false);
?>

<div class="page_index_journal isj-home-wrapper">

	<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['call_hook'][0], array( array('name'=>"Templates::Index::journal"),$_smarty_tpl ) );?>


		<section class="isj-hero" aria-label="Journal Overview">
		<div class="isj-hero-inner">
			<div class="isj-hero-content">
				<div class="isj-hero-badge">
					<span>Open Access</span>
					<span class="isj-dot">&bull;</span>
					<span>Peer-Reviewed</span>
					<?php if ($_smarty_tpl->tpl_vars['currentJournal']->value->getData('onlineIssn')) {?>
						<span class="isj-dot">&bull;</span>
						<span>e-ISSN <?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['currentJournal']->value->getData('onlineIssn') ));?>
</span>
					<?php }?>
				</div>
				<h1 class="isj-hero-title"><?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['currentJournal']->value->getLocalizedName() ));?>
</h1>
				<p class="isj-hero-subtitle">
					Department of Information Science &bull; College of Computing and Informatics &bull; Haramaya University, Ethiopia
				</p>
				<div class="isj-hero-actions">
					<a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"about",'op'=>"submissions"),$_smarty_tpl ) );?>
" class="isj-btn isj-btn-primary">
						Submit Manuscript
					</a>
					<a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"issue",'op'=>"archive"),$_smarty_tpl ) );?>
" class="isj-btn isj-btn-secondary">
						Browse Archives
					</a>
					<a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"about"),$_smarty_tpl ) );?>
" class="isj-btn isj-btn-ghost">
						About the Journal
					</a>
				</div>
			</div>

			<div class="isj-hero-aside">
				<div class="isj-hero-seal-card">
					<img src="<?php echo $_smarty_tpl->tpl_vars['baseUrl']->value;?>
/public/journals/1/pageHeaderLogoImage_en.png" alt="Haramaya University Logo" class="isj-hero-logo" />
					<div class="isj-hero-metrics">
						<div class="isj-metric-item">
							<span class="isj-metric-label">Review Process</span>
							<span class="isj-metric-value">Double-Blind Peer Review</span>
						</div>
						<div class="isj-metric-item">
							<span class="isj-metric-label">Access Model</span>
							<span class="isj-metric-value">Immediate Open Access</span>
						</div>
						<div class="isj-metric-item">
							<span class="isj-metric-label">Identifiers</span>
							<span class="isj-metric-value">DOI Enabled (Crossref Ready)</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php if ($_smarty_tpl->tpl_vars['highlights']->value->count()) {?>
		<div class="isj-highlights-wrap">
			<?php $_smarty_tpl->_subTemplateRender("app:frontend/components/highlights.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('highlights'=>$_smarty_tpl->tpl_vars['highlights']->value), 0, false);
?>
		</div>
	<?php }?>

		<div class="isj-home-grid">
		<div class="isj-home-main">

						<?php if (($_smarty_tpl->tpl_vars['activeTheme']->value && $_smarty_tpl->tpl_vars['activeTheme']->value->getOption('showDescriptionInJournalIndex')) || $_smarty_tpl->tpl_vars['journalDescription']->value) {?>
				<section class="isj-card homepage_about">
					<a id="homepageAbout"></a>
					<div class="isj-card-heading-row">
						<h2><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"about.aboutContext"),$_smarty_tpl ) );?>
</h2>
						<a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"about"),$_smarty_tpl ) );?>
" class="isj-text-link">Read more &rarr;</a>
					</div>
					<div class="isj-prose">
						<?php echo $_smarty_tpl->tpl_vars['currentContext']->value->getLocalizedData('description');?>

					</div>
				</section>
			<?php }?>

						<section class="isj-pillars" aria-label="Publishing Standards">
				<div class="isj-pillar-card">
					<div class="isj-pillar-icon">&#9733;</div>
					<h3>Rigorous Peer Review</h3>
					<p>Every manuscript undergoes objective evaluation by domain experts to uphold scholarly quality and originality.</p>
				</div>
				<div class="isj-pillar-card">
					<div class="isj-pillar-icon">&#127760;</div>
					<h3>Global Open Access</h3>
					<p>Published articles are freely accessible worldwide with no subscription barriers for readers or researchers.</p>
				</div>
				<div class="isj-pillar-card">
					<div class="isj-pillar-icon">&#9878;</div>
					<h3>Ethical Publishing</h3>
					<p>Committed to transparent editorial workflows, academic integrity, and responsible research dissemination.</p>
				</div>
			</section>

						<?php $_smarty_tpl->_subTemplateRender("app:frontend/objects/announcements_list.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('numAnnouncements'=>$_smarty_tpl->tpl_vars['numAnnouncementsHomepage']->value), 0, false);
?>

						<?php if ($_smarty_tpl->tpl_vars['issue']->value) {?>
				<section class="isj-card current_issue">
					<a id="homepageIssue"></a>
					<div class="isj-card-heading-row">
						<h2><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"journal.currentIssue"),$_smarty_tpl ) );?>
</h2>
						<span class="isj-pill"><?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['issue']->value->getIssueIdentification() ));?>
</span>
					</div>
					<?php $_smarty_tpl->_subTemplateRender("app:frontend/objects/issue_toc.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('heading'=>"h3"), 0, false);
?>
					<a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('router'=>PKP\core\PKPApplication::ROUTE_PAGE,'page'=>"issue",'op'=>"archive"),$_smarty_tpl ) );?>
" class="read_more isj-read-more-btn">
						<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['translate'][0], array( array('key'=>"journal.viewAllIssues"),$_smarty_tpl ) );?>
 &rarr;
					</a>
				</section>
			<?php } else { ?>
				<section class="isj-card isj-cfp-banner">
					<div class="isj-cfp-content">
						<span class="isj-cfp-tag">Call for Manuscripts &bull; 2026</span>
						<h2>Inaugural Issue Open for Submissions</h2>
						<p>
							We invite researchers, scholars, and practitioners to submit original research articles, review papers, and scholarly studies for upcoming issues of the <strong><?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['currentJournal']->value->getLocalizedName() ));?>
</strong>.
						</p>
						<div class="isj-cfp-actions">
							<a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"about",'op'=>"submissions"),$_smarty_tpl ) );?>
" class="isj-btn isj-btn-navy">View Author Guidelines</a>
							<a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"submission"),$_smarty_tpl ) );?>
" class="isj-btn isj-btn-outline">Make a Submission</a>
						</div>
					</div>
				</section>
			<?php }?>

						<section class="isj-card isj-roles-section" id="journalRoles">
				<div class="isj-card-heading-row">
					<h2>Journal Roles &amp; Responsibilities</h2>
					<a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"roles"),$_smarty_tpl ) );?>
" class="isj-text-link">Full Roles Page &rarr;</a>
				</div>
				<p class="isj-section-intro">
					Our editorial and publishing workflow is supported by five core roles in Open Journal Systems (OJS):
				</p>
				<div class="journal-roles-table-wrap">
					<table class="journal-roles-table">
						<thead>
							<tr>
								<th>Role</th>
								<th>Responsibilities</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td class="role-name">Journal Manager</td>
								<td>Configures the journal, settings, sections, users and roles; sets policies</td>
							</tr>
							<tr>
								<td class="role-name">Editor</td>
								<td>Screens submissions, assigns reviewers, makes decisions, oversees production</td>
							</tr>
							<tr>
								<td class="role-name">Reviewer</td>
								<td>Evaluates assigned manuscripts and submits a recommendation</td>
							</tr>
							<tr>
								<td class="role-name">Author</td>
								<td>Registers, submits manuscripts, responds to reviews and proofs</td>
							</tr>
							<tr>
								<td class="role-name">Reader</td>
								<td>Browses, searches, downloads and cites published articles</td>
							</tr>
						</tbody>
					</table>
				</div>
			</section>

		</div><!-- .isj-home-main -->

				<aside class="isj-home-sidebar">
			<?php if ($_smarty_tpl->tpl_vars['additionalHomeContent']->value) {?>
				<div class="additional_content">
					<?php echo $_smarty_tpl->tpl_vars['additionalHomeContent']->value;?>

				</div>
			<?php }?>

			<div class="isj-sidebar-card">
				<div class="isj-sidebar-card-header">For Authors &amp; Reviewers</div>
				<ul class="isj-quick-links">
					<li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"about",'op'=>"submissions"),$_smarty_tpl ) );?>
">Author Guidelines</a></li>
					<li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"about",'op'=>"submissions"),$_smarty_tpl ) );?>
#submissionChecklist">Submission Checklist</a></li>
					<li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"about",'op'=>"editorialMasthead"),$_smarty_tpl ) );?>
">Editorial Masthead</a></li>
					<li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"roles"),$_smarty_tpl ) );?>
">Journal Roles &amp; Responsibilities</a></li>
					<li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"about",'op'=>"privacy"),$_smarty_tpl ) );?>
">Privacy Statement</a></li>
					<?php if (!$_smarty_tpl->tpl_vars['isUserLoggedIn']->value) {?>
						<li><a href="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['url'][0], array( array('page'=>"user",'op'=>"register"),$_smarty_tpl ) );?>
">Register as Author / Reviewer</a></li>
					<?php }?>
				</ul>
			</div>

			<div class="isj-sidebar-card isj-info-box">
				<div class="isj-sidebar-card-header">Journal Information</div>
				<dl class="isj-info-list">
					<div>
						<dt>Abbreviation</dt>
						<dd>Haramaya Univ. J. Res.</dd>
					</div>
					<?php if ($_smarty_tpl->tpl_vars['currentJournal']->value->getData('onlineIssn')) {?>
						<div>
							<dt>Online ISSN</dt>
							<dd><?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['currentJournal']->value->getData('onlineIssn') ));?>
</dd>
						</div>
					<?php }?>
					<div>
						<dt>Publisher</dt>
						<dd>Haramaya University, Ethiopia</dd>
					</div>
					<div>
						<dt>Publishing Model</dt>
						<dd>Open Access (No Fees)</dd>
					</div>
				</dl>
			</div>
		</aside><!-- .isj-home-sidebar -->
	</div><!-- .isj-home-grid -->

</div><!-- .page_index_journal -->

<?php $_smarty_tpl->_subTemplateRender("app:frontend/components/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
