{**
 * templates/frontend/components/header.tpl
 *
 * Custom header matching user exact reference design:
 * - White header with Haramaya Logo, Information Science Journal title & subtitle, e-ISSN badge
 * - Full-width layout flush to the left
 * - Navy Blue navigation bar with Home, Current Issue, Archives, About, For Authors
 * - Top-right action button group: [ 🔍 Search ] [ Register ] [ Login ]
 *}
{strip}
	{assign var="showingLogo" value=false}
{/strip}
<!DOCTYPE html>
<html lang="{$currentLocale|replace:"_":"-"}" xml:lang="{$currentLocale|replace:"_":"-"}">
{if !$pageTitleTranslated}{capture assign="pageTitleTranslated"}{translate key=$pageTitle}{/capture}{/if}
{include file="frontend/components/headerHead.tpl"}
<body class="pkp_page_{$requestedPage|escape|default:"index"} pkp_op_{$requestedOp|escape|default:"index"}" dir="{$currentLocaleLangDir|escape|default:"ltr"}">

	<div class="pkp_structure_page">

		{* Header *}
		<header class="pkp_structure_head custom_site_header" id="headerNavigationContainer" role="banner">
			{* Skip to content nav links *}
			{include file="frontend/components/skipLinks.tpl"}

			<div class="custom_top_header_row">
				<div class="custom_brand_container">
					{capture assign="homeUrl"}{url page="index" router=PKP\core\PKPApplication::ROUTE_PAGE}{/capture}
					<a href="{$homeUrl}" class="brand_header_link">
						<img src="{$baseUrl}/public/journals/1/pageHeaderLogoImage_en.png" alt="Haramaya University Logo" class="brand_logo_img" />
						<div class="brand_title_group">
							<span class="brand_journal_title">Information Science Journal</span>
							<span class="brand_journal_sub">Department of Information Science &bull; Haramaya University, Ethiopia</span>
						</div>
					</a>
				</div>
			</div>

			<nav class="pkp_site_nav_menu custom_nav_menu" aria-label="{translate|escape key="common.navigation.site"}">
				<a id="siteNav"></a>
				<div class="custom_nav_inner">
					<ul id="navigationPrimary" class="pkp_navigation_primary pkp_nav_list">
						<li class="{if !$requestedPage || $requestedPage === 'index'}active{/if}">
							<a href="{$homeUrl}">Home</a>
						</li>
						<li class="{if $requestedPage === 'issue' && $requestedOp === 'current'}active{/if}">
							<a href="{url page="issue" op="current"}">Current Issue</a>
						</li>
						<li class="{if $requestedPage === 'issue' && $requestedOp === 'archive'}active{/if}">
							<a href="{url page="issue" op="archive"}">Archives</a>
						</li>
						<li class="has-dropdown {if $requestedPage === 'about'}active{/if}">
							<a href="{url page="about"}">About <span class="nav-caret">&#9662;</span></a>
							<ul class="dropdown-menu">
								<li><a href="{url page="about"}">About the Journal</a></li>
								<li><a href="{url page="about" op="submissions"}">Submissions</a></li>
								<li><a href="{url page="about" op="editorialMasthead"}">Editorial Masthead</a></li>
								<li><a href="{url page="roles"}">Journal Roles</a></li>
								<li><a href="{url page="about" op="privacy"}">Privacy Statement</a></li>
								<li><a href="{url page="about" op="contact"}">Contact</a></li>
							</ul>
						</li>
						<li class="has-dropdown">
							<a href="{url page="about" op="submissions"}">For Authors <span class="nav-caret">&#9662;</span></a>
							<ul class="dropdown-menu">
								<li><a href="{url page="about" op="submissions"}">Author Guidelines</a></li>
								<li><a href="{url page="about" op="submissions"}#submissionChecklist">Submission Checklist</a></li>
								<li><a href="{url page="about" op="submissions"}">Submit Manuscript</a></li>
							</ul>
						</li>
					</ul>

					{* Top Right Button Group: Search, Register, Login *}
					<div class="pkp_nav_right_actions">
						<a href="{url page="search"}" class="nav_action_btn btn_search">
							<span class="fa fa-search" aria-hidden="true"></span> Search
						</a>

						{if !$isUserLoggedIn}
							<a href="{url page="user" op="register"}" class="nav_action_btn btn_register">Register</a>
							<a href="{url page="login"}" class="nav_action_btn btn_login">Login</a>
						{else}
							<a href="{url page="submissions"}" class="nav_action_btn btn_dashboard">Dashboard</a>
							<a href="{url page="login" op="signOut"}" class="nav_action_btn btn_logout">Logout</a>
						{/if}
					</div>
				</div>
			</nav>
		</header><!-- .pkp_structure_head -->
