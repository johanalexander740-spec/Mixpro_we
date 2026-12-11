<a class="application-card" href="{{ route('applications.show', $application['slug']) }}" data-reveal>
    <span class="application-index">{{ sprintf('%02d', $index ?? 1) }}</span>
    <span class="application-content">
        <h3>{{ $application['title'] }}</h3>
        <p>{{ $application['description'] }}</p>
    </span>
    <span class="application-arrow" aria-hidden="true">↗</span>
</a>
