{**
 * templates/frontend/pages/indexJournal.tpl
 *
 * Copyright (c) 2014-2021 Simon Fraser University
 * Copyright (c) 2003-2021 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Display the index page for a journal
 *
 * @uses $currentJournal Journal This journal
 * @uses $journalDescription string Journal description from HTML text editor
 * @uses $homepageImage object Image to be displayed on the homepage
 * @uses $additionalHomeContent string Arbitrary input from HTML text editor
 * @uses $announcements array List of announcements
 * @uses $numAnnouncementsHomepage int Number of announcements to display on the
 *       homepage
 * @uses $issue Issue Current issue
 *
 * @hook Templates::Index::journal []
 *}
{include file="frontend/components/header.tpl" pageTitleTranslated=$currentJournal->getLocalizedName()}

<div class="page_index_journal isj-home-wrapper">

	{call_hook name="Templates::Index::journal"}

	{* Hero Section *}
	<section class="isj-hero" aria-label="Journal Overview">
		<div class="isj-hero-inner">
			<div class="isj-hero-content">
				<div class="isj-hero-badge">
					<span>Open Access</span>
					<span class="isj-dot">&bull;</span>
					<span>Peer-Reviewed</span>
					{if $currentJournal->getData('onlineIssn')}
						<span class="isj-dot">&bull;</span>
						<span>e-ISSN {$currentJournal->getData('onlineIssn')|escape}</span>
					{/if}
				</div>
				<h1 class="isj-hero-title">{$currentJournal->getLocalizedName()|escape}</h1>
				<p class="isj-hero-subtitle">
					Department of Information Science &bull; College of Computing and Informatics &bull; Haramaya University, Ethiopia
				</p>
				<div class="isj-hero-actions">
					<a href="{url page="about" op="submissions"}" class="isj-btn isj-btn-primary">
						Submit Manuscript
					</a>
					<a href="{url page="issue" op="archive"}" class="isj-btn isj-btn-secondary">
						Browse Archives
					</a>
					<a href="{url page="about"}" class="isj-btn isj-btn-ghost">
						About the Journal
					</a>
				</div>
			</div>

			<div class="isj-hero-aside">
				<div class="isj-hero-seal-card">
					<img src="{$baseUrl}/public/journals/1/pageHeaderLogoImage_en.png" alt="Haramaya University Logo" class="isj-hero-logo" />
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

	{if $highlights->count()}
		<div class="isj-highlights-wrap">
			{include file="frontend/components/highlights.tpl" highlights=$highlights}
		</div>
	{/if}

	{* Main Two-Column Homepage Grid *}
	<div class="isj-home-grid">
		<div class="isj-home-main">

			{* About / Journal Description *}
			{if ($activeTheme && $activeTheme->getOption('showDescriptionInJournalIndex')) || $journalDescription}
				<section class="isj-card homepage_about">
					<a id="homepageAbout"></a>
					<div class="isj-card-heading-row">
						<h2>{translate key="about.aboutContext"}</h2>
						<a href="{url page="about"}" class="isj-text-link">Read more &rarr;</a>
					</div>
					<div class="isj-prose">
						{$currentContext->getLocalizedData('description')}
					</div>
				</section>
			{/if}

			{* Three Key Pillars *}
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

			{* Announcements *}
			{include file="frontend/objects/announcements_list.tpl" numAnnouncements=$numAnnouncementsHomepage}

			{* Current Issue or Call for Papers Banner *}
			{if $issue}
				<section class="isj-card current_issue">
					<a id="homepageIssue"></a>
					<div class="isj-card-heading-row">
						<h2>{translate key="journal.currentIssue"}</h2>
						<span class="isj-pill">{$issue->getIssueIdentification()|escape}</span>
					</div>
					{include file="frontend/objects/issue_toc.tpl" heading="h3"}
					<a href="{url router=PKP\core\PKPApplication::ROUTE_PAGE page="issue" op="archive"}" class="read_more isj-read-more-btn">
						{translate key="journal.viewAllIssues"} &rarr;
					</a>
				</section>
			{else}
				<section class="isj-card isj-cfp-banner">
					<div class="isj-cfp-content">
						<span class="isj-cfp-tag">Call for Manuscripts &bull; 2026</span>
						<h2>Inaugural Issue Open for Submissions</h2>
						<p>
							We invite researchers, scholars, and practitioners to submit original research articles, review papers, and scholarly studies for upcoming issues of the <strong>{$currentJournal->getLocalizedName()|escape}</strong>.
						</p>
						<div class="isj-cfp-actions">
							<a href="{url page="about" op="submissions"}" class="isj-btn isj-btn-navy">View Author Guidelines</a>
							<a href="{url page="submission"}" class="isj-btn isj-btn-outline">Make a Submission</a>
						</div>
					</div>
				</section>
			{/if}

			{* Journal Roles & Responsibilities Table *}
			<section class="isj-card isj-roles-section" id="journalRoles">
				<div class="isj-card-heading-row">
					<h2>Journal Roles &amp; Responsibilities</h2>
					<a href="{url page="roles"}" class="isj-text-link">Full Roles Page &rarr;</a>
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

		{* Right Sidebar Column *}
		<aside class="isj-home-sidebar">
			{if $additionalHomeContent}
				<div class="additional_content">
					{$additionalHomeContent}
				</div>
			{/if}

			<div class="isj-sidebar-card">
				<div class="isj-sidebar-card-header">For Authors &amp; Reviewers</div>
				<ul class="isj-quick-links">
					<li><a href="{url page="about" op="submissions"}">Author Guidelines</a></li>
					<li><a href="{url page="about" op="submissions"}#submissionChecklist">Submission Checklist</a></li>
					<li><a href="{url page="about" op="editorialMasthead"}">Editorial Masthead</a></li>
					<li><a href="{url page="roles"}">Journal Roles &amp; Responsibilities</a></li>
					<li><a href="{url page="about" op="privacy"}">Privacy Statement</a></li>
					{if !$isUserLoggedIn}
						<li><a href="{url page="user" op="register"}">Register as Author / Reviewer</a></li>
					{/if}
				</ul>
			</div>

			<div class="isj-sidebar-card isj-info-box">
				<div class="isj-sidebar-card-header">Journal Information</div>
				<dl class="isj-info-list">
					<div>
						<dt>Abbreviation</dt>
						<dd>Haramaya Univ. J. Res.</dd>
					</div>
					{if $currentJournal->getData('onlineIssn')}
						<div>
							<dt>Online ISSN</dt>
							<dd>{$currentJournal->getData('onlineIssn')|escape}</dd>
						</div>
					{/if}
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

{include file="frontend/components/footer.tpl"}
