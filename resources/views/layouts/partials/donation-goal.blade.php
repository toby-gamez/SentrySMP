{{-- Sits in the free middle of the fixed-height #login-box, so the header keeps its height. --}}
<div class="goal-bar" id="goal-bar">
    <div class="goal-text">
        <span class="goal-title">{{ $donationGoal['title'] }}</span>
        <button type="button" class="goal-help" aria-label="How does the donation goal work?" aria-expanded="false"
                onclick="event.stopPropagation(); this.setAttribute('aria-expanded', !document.getElementById('goal-info').toggleAttribute('hidden'))">?</button>
        <span class="goal-amount">€{{ number_format($donationGoal['collected_amount'], 2) }} / €{{ number_format($donationGoal['target_amount'], 2) }}</span>
        @if($donationGoal['status'] === 'reached')
            <span class="goal-time">REACHED!</span>
        @else
            <span class="goal-time" id="goal-time" data-seconds="{{ $donationGoal['seconds_remaining'] }}"></span>
        @endif
    </div>
    <div class="goal-info" id="goal-info" hidden>Every purchase you make in our shop counts towards this goal.</div>
    <div class="goal-track"><div class="goal-fill" style="width: {{ $donationGoal['percent'] }}%"></div></div>
</div>
<script>
    document.addEventListener('click', function (e) {
        var info = document.getElementById('goal-info');
        if (info && !info.contains(e.target)) {
            info.hidden = true;
            document.querySelector('.goal-help').setAttribute('aria-expanded', 'false');
        }
    });
    (function () {
        var el = document.getElementById('goal-time');
        if (!el) return;
        var end = Date.now() + el.dataset.seconds * 1000;
        function tick() {
            var s = Math.max(0, Math.round((end - Date.now()) / 1000));
            if (!s) { document.getElementById('goal-bar').style.display = 'none'; return; }
            var d = Math.floor(s / 86400), h = Math.floor(s % 86400 / 3600), m = Math.floor(s % 3600 / 60);
            el.textContent = d ? d + 'd ' + h + 'h' : h ? h + 'h ' + m + 'm' : m + 'm ' + (s % 60) + 's';
            setTimeout(tick, 1000);
        }
        tick();
    })();
</script>
