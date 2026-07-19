@extends('layouts.app')

@section('title', 'Editor Dashboard | UniEquiv Admin')

@section('content')
<!-- Header Section -->
<div class="mb-stack-lg">
    <h1 class="font-headline-lg text-headline-lg text-primary mb-1">Admin Dashboard</h1>
    <p class="text-on-surface-variant">Welcome back! </p>
</div>

<!-- Bento Stats Grid -->
<div class="bento-grid mb-gutter">
    <!-- Main Stat Card -->
    <div class="col-span-12 lg:col-span-4 bg-white border border-outline-variant rounded-xl p-stack-lg stats-card flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-4">
                <span class="material-symbols-outlined text-primary bg-primary-container/20 p-2 rounded-lg">send</span>
                <span class="text-xs font-bold text-secondary uppercase tracking-wider">Total</span>
            </div>
            <h3 class="font-label-md text-on-surface-variant mb-1">My Submitted Requests</h3>
            <p class="font-display-lg text-display-lg text-primary">124</p>
        </div>
        <div class="mt-4 flex items-center text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded w-fit">
            <span class="material-symbols-outlined text-sm mr-1">trending_up</span>
            +12% from last month
        </div>
    </div>

    <!-- Approved Stat Card -->
    <div class="col-span-12 md:col-span-6 lg:col-span-4 bg-white border border-outline-variant rounded-xl p-stack-lg stats-card flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-4">
                <span class="material-symbols-outlined text-primary bg-primary-container/20 p-2 rounded-lg">verified</span>
                <span class="text-xs font-bold text-secondary uppercase tracking-wider">Completed</span>
            </div>
            <h3 class="font-label-md text-on-surface-variant mb-1">Approved Certificates</h3>
            <p class="font-display-lg text-display-lg text-primary">98</p>
        </div>
        <div class="mt-4">
            <div class="w-full bg-surface-variant h-1.5 rounded-full overflow-hidden">
                <div class="bg-primary h-full" style="width: 79%;"></div>
            </div>
            <p class="text-xs mt-2 text-on-surface-variant">79% Approval Rate</p>
        </div>
    </div>

    <!-- Drafts Stat Card -->
    <div class="col-span-12 md:col-span-6 lg:col-span-4 bg-white border border-outline-variant rounded-xl p-stack-lg stats-card flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-4">
                <span class="material-symbols-outlined text-primary bg-primary-container/20 p-2 rounded-lg">edit_note</span>
                <span class="text-xs font-bold text-secondary uppercase tracking-wider">In Progress</span>
            </div>
            <h3 class="font-label-md text-on-surface-variant mb-1">Drafts</h3>
            <p class="font-display-lg text-display-lg text-primary">12</p>
        </div>
        <p class="text-xs mt-4 text-on-surface-variant">4 drafts expiring in 2 days</p>
    </div>
</div>

<div class="bento-grid">
    <!-- Recent Activity Table -->
    <div class="col-span-12 lg:col-span-12 bg-white border border-outline-variant rounded-xl overflow-hidden flex flex-col shadow-sm">
           <x-editor.recent-requests role="admin" />
    </div>

    
</div>
@endsection
