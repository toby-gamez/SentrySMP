@extends('layouts.app')
@section('title', 'Changelog — SentrySMP')

@section('content')
<div class="main-wrapper">
    <p class="main">Changelog</p>
</div>

<div class="changelog-tabs">
    <button class="changelog-tab active" onclick="switchTab('web', this)">
        <i class="bi bi-globe"></i> Web
    </button>
    <button class="changelog-tab" onclick="switchTab('sentryapi', this)">
        <i class="bi bi-plugin"></i> SentryAPI
    </button>
    <button class="changelog-tab" onclick="switchTab('sentrytiers', this)">
        <i class="bi bi-gem"></i> SentryTiers
    </button>
</div>

{{-- Web tab --}}
<div id="tab-web" class="changelog-section">
    <p>If you want to contribute, submit an issue or check our code, here you are:
        <a target="_blank" href="https://github.com/toby-gamez/sentrysmp">Github</a>
    </p>

    <h2>4.2.2</h2>

    <ul>
        <li>added root password as a security guarantee in password management</li>
    </ul>

    <h2>4.2.1</h2>

    <ul>
        <li>resetable admin password</li>
    </ul>

    <h2>4.2</h2>

    <ul>
        <li>added donation goal</li>
    </ul>

    <h2>4.1.2</h2>

    <ul>
        <li>updated logo</li>
    </ul>

    <h2>4.1.1</h2>

    <ul>
        <li>fixed vouchers in admin panel</li>
        <li>fixed light mode on various pages</li>
        <li>updated Privacy Policy and Terms of Use to reflect new webhook</li>
        <li>added debug pay button</li>
        <li>added Discord webhook for sending product info to a Discord channel</li>
    </ul>

    <h2>4.1</h2>

    <ul>
        <li>refined UI elements</li>
        <li>added seasons</li>
    </ul>

    <h2>4.0.2</h2>

    <ul>
        <li>stronger security measures and better transaction handling</li>
    </ul>

    <h2>4.0.1</h2>

    <ul>
        <li>added debug testing for command queue</li>
    </ul>


    <h2>4.0</h2>
    <ul>
        <li>full backend rewrite from .NET (Blazor + ASP.NET) to Laravel 12 (PHP)</li>
        <li>new unified shop with dynamic categories and products managed from Admin</li>
        <li>category and product sorting via drag-and-drop in Admin</li>
        <li>atomic payment processing</li>
        <li>admin guides added to all major admin pages</li>
        <li>added vote for us page</li>
        <li>maintenance mode automation via FTP</li>
        <li>category navigation now ordered by sort order</li>
    </ul>

    <h2>3.7.7</h2>
    <ul>
        <li>improved logos</li>
        <li>changed coins to gems</li>
        <li>introduced dynmap</li>
        <li>fixedd Minecraft server connection with website</li>
    </ul>

    <h2>3.7.6</h2>
    <ul>
        <li>added support for game statistics on profile</li>
        <li>added SentryTiers plugin in changelog</li>
    </ul>

    <h2>3.7.5</h2>
    <ul>
        <li>added profiles</li>
        <li>added money and coins support</li>
        <li>added ban list</li>
        <li>added active people list</li>
        <li>added better image upload in Admin</li>
        <li>added ranks</li>
        <li>fixed some mobile styles</li>
        <li>fixed price serialization</li>
    </ul>

    <h2>3.7</h2>
    <ul>
        <li>added scoreboard and voucher anonymous endpoints for SentryAPI</li>
        <li>now using SentryAPI (custom plugin) instead of RCON</li>
        <li>added SentryAPI changelog on web</li>
    </ul>

    <h2>3.6</h2>
    <ul>
        <li>added vouchers</li>
        <li>fixed scoreboard</li>
        <li>polished some styles</li>
        <li>moved images to a dedicated server</li>
    </ul>

    <h2>3.5.1</h2>
    <ul>
        <li>fixed refusing payment when only ranks were in the cart</li>
    </ul>

    <h2>3.5</h2>
    <ul>
        <li>redesigned UI and improved</li>
        <li>fixed server health checking</li>
        <li>fixed some cart bugs</li>
        <li>added server changelog on web</li>
        <li>added server maintenance tracker</li>
    </ul>

    <h2>3.4.2</h2>
    <ul>
        <li>fixed some minor bugs</li>
        <li>edited rendering of shop items</li>
    </ul>

    <h2>3.4.1</h2>
    <ul>
        <li>fixed login errors in Admin panel</li>
    </ul>

    <h2>3.4</h2>
    <ul>
        <li>made dark mode as default</li>
        <li>added Scoreboard</li>
        <li>better support for RCON commands in Checkout</li>
        <li>improved ranks in Our Team</li>
        <li>added Other shopping category</li>
        <li>fixed product counting when limited availability</li>
    </ul>

    <h2>3.3.1</h2>
    <ul>
        <li>fixed Stripe integration</li>
        <li>fixed adding coins</li>
        <li>added clarity to summary table in Checkout</li>
    </ul>

    <h2>3.3</h2>
    <ul>
        <li>fixed a bug when buying things was for free in certain scenarios</li>
        <li>added payment gateway manager</li>
        <li>added system for limit of purchasable items</li>
        <li>removed Christmas style</li>
        <li>disabled multi selection on Ranks and Battle passes</li>
    </ul>

    <h2>3.2.3</h2>
    <ul>
        <li>added support for arrangement in Our Team</li>
    </ul>

    <h2>3.2.2</h2>
    <ul>
        <li>fixed server connection issue with ranks</li>
        <li>added support for commands in battle passes</li>
    </ul>

    <h2>3.2.1</h2>
    <ul>
        <li>added support for Admin rank in <a href="/our-team">Our Team</a></li>
        <li>added feedback for saving team in Admin</li>
    </ul>

    <h2>3.2</h2>
    <ul>
        <li>added Server menu on <a href="/">home page</a></li>
    </ul>

    <h2>3.1.3</h2>
    <ul>
        <li>added Media Rules page</li>
        <li>changed year in footer to 2026</li>
    </ul>

    <h2>3.1.2</h2>
    <ul>
        <li>fixed buying ranks, getting them a paying for them</li>
    </ul>

    <h2>3.1.1</h2>
    <ul>
        <li>added checking server connection before paying</li>
        <li>added support line in footer</li>
        <li>fixed snowflakes on mobile</li>
        <li>fixed Privacy Policy</li>
    </ul>

    <h2>3.1</h2>
    <ul>
        <li>added snowflakes effect for Christmas time</li>
        <li>added Christmas theme</li>
        <li>added Gems, removed Shards</li>
    </ul>

    <h2>3.0.7</h2>
    <ul>
        <li>finally fixed executing RCON commands</li>
        <li>better UI in Successful Payment page</li>
        <li>updated CoreRCON library</li>
    </ul>

    <h2>3.0.6</h2>
    <ul>
        <li>added Media rank into the Our Team</li>
    </ul>

    <h2>3.0.5</h2>
    <ul>
        <li>added Leader rank into the Our Team</li>
    </ul>

    <h2>3.0.4</h2>
    <ul>
        <li>added Staff Rules and updated Terms of Use</li>
    </ul>

    <h2>3.0.3</h2>
    <ul>
        <li>fixed images handling - now working as expected</li>
    </ul>

    <h2>3.0.2</h2>
    <ul>
        <li>better handling Our Team</li>
        <li>added images handling</li>
    </ul>

    <h2>3.0.1</h2>
    <ul>
        <li>fixed executing commands on server on the web side</li>
    </ul>

    <h2>3.0</h2>
    <ul>
        <li>full backend refresh (Blazor)</li>
        <li>fixed many typos and issues</li>
        <li>better styling and adapting</li>
    </ul>

    <h2>2.6.6</h2>
    <ul>
        <li>fixed some typos</li>
        <li>added clarity to navbar hovered item</li>
        <li>fixed port for Bedrock players</li>
        <li>fixed admin panel not properly displayed with navbar</li>
        <li>fixed gif spacing in "About Server"</li>
        <li>fixed cookie banner showing on the top</li>
        <li>fixed battle pass title in Home</li>
    </ul>

    <h2>2.6.5</h2>
    <ul>
        <li>added navbar for Entry page</li>
        <li>navbar is now semi-transparent</li>
        <li>fixed header styles to look good with transparent floating navbar</li>
        <li>fixed Bedrock port and Bedrock player names</li>
    </ul>

    <h2>2.6</h2>
    <ul>
        <li>added <a href="/">Entry page</a></li>
    </ul>

    <h2>2.5</h2>
    <ul>
        <li>added battle passes section</li>
        <li>news are now loading directly from the Discord channel "Announcements", 3 of the latest news are now displayed on the homepage</li>
        <li>redesign of Our Team page</li>
        <li>fixed syntax errors in handling the payment, that caused the reward RCON errors</li>
        <li>fixed showing and counting coins in the cart and checkout</li>
        <li>fixed some price formating issues in some scenarios (7€ → €7)</li>
        <li>added support for Eternal rank</li>
    </ul>

    <h2>2.4</h2>
    <ul>
        <li>spawners are now coins</li>
        <li>removed community</li>
        <li>rewritten executing commands and success page, now more secure and actually functional 🎊</li>
        <li>fixed some bugs and did improvements</li>
    </ul>

    <h2>2.3.1</h2>
    <ul>
        <li>clean install on store.sentrysmp.eu</li>
        <li>fixed saving payment details in databases, better structures</li>
        <li>fixed removing from database</li>
    </ul>

    <h2>2.3</h2>
    <ul>
        <li>added documentation in README.md</li>
        <li>fixed security problems with our API keys, RCON, Stripe and Paypal credentials</li>
        <li>this project is now on <a target="_blank" href="https://github.com/toby-gamez/sentrysmp">Github</a></li>
    </ul>

    <h2>2.2</h2>
    <ul>
        <li>changed Privacy Policy</li>
        <li>fixed prices in cart</li>
        <li>changed Terms of Use</li>
        <li>added ranks</li>
        <li>added total price next to Cart button in login panel</li>
        <li>changed currency order (now symbol and then price)</li>
        <li>fixed stacking commands and removing databases when paying</li>
        <li>fixed system for already running commands so that the system does not use them as pending</li>
        <li>separated Minecraft Server Rules and Server Rules</li>
        <li>all link to Home page now use "/" not "index.php"</li>
        <li>slightly changed red color, now more pink</li>
    </ul>

    <h2>2.1</h2>
    <ul>
        <li>fixed a critical mistake when purchasing items (previous payment commands were also included)</li>
        <li>fixed dark mode</li>
        <li>added support for rewriting Our Team page in admin</li>
        <li>fixed logging in for cracked players</li>
        <li>fixed text arrangement</li>
        <li>added button hierarchy</li>
        <li>changed font Poppins to Outfit</li>
        <li>centered logo in navigation</li>
        <li>added notifications</li>
        <li>added quantity for each item</li>
        <li>removed text where it was for support purposes only</li>
        <li>overall improvements</li>
    </ul>

    <h2>2.0.1</h2>
    <ul>
        <li>fixed price counting in Paypal checkouts</li>
    </ul>

    <h2>2.0</h2>
    <ul>
        <li>resolved issues connecting admin login with Minecraft login</li>
        <li>added Minecraft connection</li>
        <li>updated Our Team members</li>
        <li>implemented new payment systems</li>
        <li>fixed numerous bugs</li>
        <li>enhanced security features</li>
        <li>added listings for paid and VIP users</li>
        <li>rebuilt how keys and spawners function</li>
        <li>configured server and integrated website connection</li>
        <li>updated and optimized databases</li>
        <li>added join manual</li>
        <li>reordered index's items</li>
        <li>edited footer</li>
    </ul>

    <h2>1.3</h2>
    <ul>
        <li>resolved multiple issues with .htaccess/web.config and improved URL shortening (e.g., index.html → index)</li>
        <li>resolved infinite redirect loops</li>
        <li>enhanced overall user experience</li>
    </ul>

    <h2>1.2</h2>
    <ul>
        <li>changed a little Privacy Policy</li>
        <li>added light mode and switch</li>
        <li>fixed many issues with styles</li>
        <li>added 2 background images (for theme), not static</li>
    </ul>

    <h2>1.1.3</h2>
    <ul>
        <li>added login system</li>
        <li>edited some styles for buttons</li>
        <li>removed banner</li>
        <li>edited navbar</li>
        <li>fixed <code>z-index</code> errors</li>
        <li>edited Our Team</li>
    </ul>

    <h2>1.1.2</h2>
    <ul>
        <li>editable keys and admin keys</li>
        <li>edited Our Team</li>
        <li>added banner for Tiktok and Vote</li>
        <li>removed file extensions (.html, .php, and more) from the end of displayed files</li>
        <li>added 404 page</li>
        <li>redirecting from http to https</li>
        <li>fixed issues with removing file extensions</li>
    </ul>

    <h2>1.1.1</h2>
    <ul>
        <li>better word formulations</li>
        <li>general improvements</li>
        <li>added Terms of Use</li>
        <li>fixed some text errors</li>
    </ul>

    <h2>1.1</h2>
    <ul>
        <li>added analytics and better support for Google search</li>
        <li>updated Our Team page</li>
        <li>updated navigation</li>
        <li>added <a href="/privacy">Privacy Policy</a></li>
        <li>added cookie banner</li>
        <li>fixed numbers in Discord and Java server members in header</li>
    </ul>

    <h2>1.0</h2>
    <ul>
        <li>Complete page layout created</li>
        <li>Basic CSS styles implemented</li>
        <li>Navigation bar added</li>
        <li>Footer created</li>
        <li>Header with background image added</li>
        <li>Changelog section added</li>
        <li>Mobile responsiveness implemented</li>
        <li>Admin panel and database support added</li>
        <li>Cart and server information sections created</li>
        <li>Favicon icon added</li>
    </ul>
</div>

{{-- SentryAPI tab --}}
<div id="tab-sentryapi" class="changelog-section" style="display:none">
    <p class="server-loading" id="sentryapi-loading">Loading SentryAPI releases...</p>
    <p class="error" id="sentryapi-error" style="display:none"></p>
    <div id="sentryapi-entries"></div>
</div>

{{-- SentryTiers tab --}}
<div id="tab-sentrytiers" class="changelog-section" style="display:none">
    <p class="server-loading" id="sentrytiers-loading">Loading SentryTiers releases...</p>
    <p class="error" id="sentrytiers-error" style="display:none"></p>
    <div id="sentrytiers-entries"></div>
</div>
@endsection

@push('scripts')
<script>
var sentryApiLoaded = false;
var sentryTiersLoaded = false;

function switchTab(name, btn) {
    document.querySelectorAll('.changelog-section').forEach(function(el) { el.style.display = 'none'; });
    document.querySelectorAll('.changelog-tab').forEach(function(el) { el.classList.remove('active'); });
    document.getElementById('tab-' + name).style.display = '';
    btn.classList.add('active');

    if (name === 'sentryapi' && !sentryApiLoaded) loadGithubReleases('sentryapi', 'toby-gamez/SentryAPI');
    if (name === 'sentrytiers' && !sentryTiersLoaded) loadGithubReleases('sentrytiers', 'toby-gamez/SentryTiers');
}

function loadGithubReleases(tab, repo) {
    fetch('https://api.github.com/repos/' + repo + '/releases', {
        headers: { 'Accept': 'application/vnd.github+json' }
    })
    .then(function(r) { return r.ok ? r.json() : Promise.reject(r.status); })
    .then(function(releases) {
        document.getElementById(tab + '-loading').style.display = 'none';
        var container = document.getElementById(tab + '-entries');
        if (!releases.length) {
            container.innerHTML = '<p style="color:#888">No releases found.</p>';
            return;
        }
        container.innerHTML = releases.map(function(rel) {
            var date = rel.published_at ? new Date(rel.published_at).toLocaleDateString('cs-CZ', {day:'numeric',month:'long',year:'numeric'}) : '';
            var time = rel.published_at ? new Date(rel.published_at).toLocaleTimeString('cs-CZ', {hour:'2-digit',minute:'2-digit'}) : '';
            return '<div class="server-entry">'
                + '<div class="server-entry-meta"><i class="bi bi-tag"></i> <strong>' + escHtml(rel.tag_name || '') + '</strong>'
                + (date ? ' <span class="server-entry-time"><i class="bi bi-calendar3"></i> ' + date + ' ' + time + '</span>' : '')
                + '</div>'
                + '<div class="server-entry-content">' + markdownToHtml(rel.body || '') + '</div>'
                + '</div>';
        }).join('');
        if (tab === 'sentryapi') sentryApiLoaded = true;
        else sentryTiersLoaded = true;
    })
    .catch(function() {
        document.getElementById(tab + '-loading').style.display = 'none';
        var err = document.getElementById(tab + '-error');
        err.textContent = 'Failed to load releases from GitHub.';
        err.style.display = '';
    });
}

function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function markdownToHtml(md) {
    // Remove first ## heading (release title already shown in meta)
    md = md.replace(/^##[^\n]*\n?/, '');
    var lines = md.split('\n');
    var html = '';
    var inList = false;
    lines.forEach(function(line) {
        var h3 = line.match(/^### (.+)/);
        var h2 = line.match(/^## (.+)/);
        var h1 = line.match(/^# (.+)/);
        var li = line.match(/^[-*] (.+)/);
        if (h3) { if (inList) { html += '</ul>'; inList = false; } html += '<h5>' + escHtml(h3[1]) + '</h5>'; }
        else if (h2) { if (inList) { html += '</ul>'; inList = false; } html += '<h4>' + escHtml(h2[1]) + '</h4>'; }
        else if (h1) { if (inList) { html += '</ul>'; inList = false; } html += '<h3>' + escHtml(h1[1]) + '</h3>'; }
        else if (li) { if (!inList) { html += '<ul>'; inList = true; } html += '<li>' + escHtml(li[1]) + '</li>'; }
        else { if (inList) { html += '</ul>'; inList = false; } if (line.trim()) html += '<p>' + escHtml(line) + '</p>'; }
    });
    if (inList) html += '</ul>';
    return html;
}
</script>
@endpush
