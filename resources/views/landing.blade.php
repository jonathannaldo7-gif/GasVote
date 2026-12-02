<x-layouts.app>
    <x-landing.hero />
    <x-landing.how-it-works :steps="$steps" />
    <x-landing.package-section :packages="$packages" />
    <x-landing.event-section :events="$events" :filters="$eventFilters" />
    <x-landing.cta />
</x-layouts.app>
