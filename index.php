<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>FleetFix Pro | Truck Work Order System</title>
<link rel="icon" href="data:,">

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Inter',sans-serif;
    background:#020617;
    color:white;
    overflow:hidden;
}

body.light-mode {
    background: #f1f5f9;
    color: #1e293b;
}

body.light-mode .glass {
    background: rgba(255,255,255,0.85);
    border: 1px solid rgba(0,0,0,0.08);
    color: #1e293b;
}

.notification-panel {
  background: #0f172a !important;
  opacity: 1;
  isolation: isolate;
}

body.light-mode .notification-panel {
  background: #ffffff !important;
  color: #1e293b;
}

body.light-mode .sidebar-item {
    color: #64748b;
}

body.light-mode .sidebar-item:hover {
    background: rgba(59,130,246,0.1);
    color: #1e293b;
}

body.light-mode .sidebar-item.active {
    background: rgba(59,130,246,0.15);
    color: #3b82f6;
}

body.light-mode input,
body.light-mode select,
body.light-mode textarea {
    background: #f8fafc;
    border-color: #e2e8f0;
    color: #1e293b;
}

body.light-mode table thead {
    background: #f1f5f9;
}

body.light-mode table tbody tr:hover {
    background: #f8fafc;
}

body.light-mode table tbody tr {
    border-color: #e2e8f0;
}

.glass{
    background:rgba(15,23,42,.7);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,.05);
}

.sidebar-item{
    transition:.2s;
}

.sidebar-item:hover{
    background:rgba(59,130,246,.1);
    border-left:4px solid #3b82f6;
}

.sidebar-item.active{
    background:rgba(59,130,246,.15);
    border-left:4px solid #3b82f6;
    color:#3b82f6;
}

::-webkit-scrollbar{
    width:6px;
}

::-webkit-scrollbar-thumb{
    background:#334155;
    border-radius:10px;
}

body.light-mode ::-webkit-scrollbar-thumb {
    background: #cbd5e1;
}

[x-cloak]{
    display:none !important;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fadeIn 0.3s ease-out;
}

@keyframes slideInRight {
    from { opacity: 0; transform: translateX(20px); }
    to { opacity: 1; transform: translateX(0); }
}

.animate-slide-in {
    animation: slideInRight 0.4s ease-out;
}

@keyframes pulse-ring {
    0% { transform: scale(0.8); opacity: 1; }
    100% { transform: scale(1.5); opacity: 0; }
}

.pulse-ring {
    animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

.status-badge {
    transition: all 0.2s ease;
}

.status-badge:hover {
    transform: scale(1.05);
}

@media print {
    .no-print { display: none !important; }
    .print-only { display: block !important; }
    body { background: white !important; color: black !important; overflow: visible !important; }
    .glass { background: white !important; border: 1px solid #ddd !important; }
    aside, header, .no-print { display: none !important; }
    main { margin: 0 !important; padding: 20px !important; }
}

.print-only { display: none; }

.timeline-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    position: relative;
}

.timeline-dot::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: white;
}

.login-shell {
    position: relative;
    overflow: hidden;
    background: radial-gradient(circle at top right, rgba(59,130,246,.22), transparent 38%), #020617;
}

.login-intro {
    position: absolute;
    inset: 0;
    z-index: 20;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    pointer-events: none;
    animation: loginLogoIntro 2.3s cubic-bezier(.2,.7,.25,1) both;
}

.login-intro-mark {
    display: grid;
    width: 5rem;
    height: 5rem;
    place-items: center;
    border-radius: 1.5rem;
    background: #2563eb;
    box-shadow: 0 20px 60px rgba(37,99,235,.35);
}

.login-intro-mark svg {
    width: 2.5rem;
    height: 2.5rem;
}

.login-intro-title {
    font-size: 2rem;
    font-weight: 900;
    letter-spacing: -.04em;
}

.login-card-hidden {
    visibility: hidden;
    opacity: 0;
    transform: translateY(28px) scale(.94);
}

.login-card-visible {
    visibility: visible;
    animation: loginCardPop .75s cubic-bezier(.2,.8,.25,1) both,
        loginCardSway 7s ease-in-out .75s infinite;
}

@keyframes loginLogoIntro {
    0% { opacity: 0; transform: scale(.45); }
    22% { opacity: 1; transform: scale(1); }
    62% { opacity: 1; transform: scale(1.2); }
    100% { opacity: 0; transform: scale(1.85); }
}

@keyframes loginCardPop {
    0% { opacity: 0; transform: translateY(28px) scale(.94); }
    72% { opacity: 1; transform: translateY(-4px) scale(1.015); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
}

@keyframes loginCardSway {
    0% { translate: -4px 0; }
    50% { translate: 4px -3px; }
    100% { translate: -4px 0; }
}

@media (prefers-reduced-motion: reduce) {
    .login-intro { animation-duration: .01ms; }
    .login-card-visible { animation: none; opacity: 1; transform: none; translate: none; }
}

body.light-mode .login-shell {
    background: radial-gradient(circle at top right, rgba(59,130,246,.18), transparent 38%), #e2e8f0;
}
</style>
<base target="_blank">
</head>

<body x-data="fleetApp()" x-init="init()" :class="{'light-mode': lightMode}">

<!-- LOGIN -->
<div x-show="!isAuthenticated" x-cloak class="login-shell min-h-screen flex items-center justify-center p-6">
<div x-show="loginIntroPlaying" x-cloak class="login-intro" aria-hidden="true">
<div class="login-intro-mark"><i data-lucide="truck"></i></div>
<h1 class="login-intro-title">FleetFix <span class="text-blue-500">Pro</span></h1>
</div>
<div class="glass w-full max-w-md rounded-3xl p-8 shadow-2xl" :class="loginCardVisible ? 'login-card-visible' : 'login-card-hidden'">
<div class="flex items-center gap-3 mb-8">
<div class="bg-blue-600 p-3 rounded-xl">
<i data-lucide="truck" class="w-6 h-6"></i>
</div>
<div>
<h1 class="text-2xl font-black">FleetFix <span class="text-blue-500">Pro</span></h1>
<p class="text-sm text-slate-400">Fleet operations portal</p>
</div>
</div>

<h2 class="text-3xl font-black mb-2" x-text="setupRequired ? 'Create administrator account' : 'Sign in'">Sign in</h2>
<p class="text-slate-400 text-sm mb-6" x-text="setupRequired ? 'Create the first administrator account to get started.' : 'Sign in with your account.'"></p>

<form @submit.prevent="login()" class="space-y-4">
<p x-show="serverError" x-text="serverError" class="text-sm text-red-400"></p>
<input x-show="setupRequired" x-model="loginForm.name" type="text" placeholder="Your name" autocomplete="name" maxlength="80" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" :required="setupRequired">
<input x-model="loginForm.username" type="text" placeholder="Username" autocomplete="username" minlength="3" maxlength="32" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<input x-model="loginForm.password" type="password" placeholder="Password (at least 12 characters for setup)" :autocomplete="setupRequired ? 'new-password' : 'current-password'" :minlength="setupRequired ? 12 : 1" maxlength="200" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<p x-show="loginError" x-text="loginError" class="text-sm text-red-400"></p>
<button type="submit" :disabled="!serverReady || serverBusy" class="w-full bg-blue-600 hover:bg-blue-700 disabled:opacity-50 py-4 rounded-xl font-bold transition" x-text="serverBusy ? 'Please wait...' : (setupRequired ? 'Create Administrator' : 'Sign In')"></button>
</form>

<div x-show="setupRequired" class="mt-6 pt-6 border-t border-slate-800 text-xs text-slate-400">
Your password is stored as a secure hash. The administrator can create additional accounts after setup.
</div>
</div>
</div>

<div x-show="isAuthenticated" x-cloak class="flex h-screen overflow-hidden">

<!-- SIDEBAR -->
<aside :class="sidebarCollapsed ? 'w-20' : 'w-72'" class="glass h-full flex flex-col shrink-0 overflow-x-hidden no-print transition-[width] duration-300">

<div class="p-6 border-b border-slate-800" :class="sidebarCollapsed ? 'p-4' : 'p-6'">
<div class="flex items-center gap-3" :class="sidebarCollapsed ? 'justify-center' : ''">
<div class="bg-blue-600 p-3 rounded-xl">
<i data-lucide="truck" class="w-6 h-6"></i>
</div>

<div x-show="!sidebarCollapsed" x-transition.opacity>
<h1 class="text-xl font-black">FleetFix <span class="text-blue-500">Pro</span></h1>
<p class="text-xs text-slate-400">Operations Center</p>
</div>
</div>
</div>

<nav class="flex-1 p-4 space-y-2 overflow-y-auto" :class="sidebarCollapsed ? 'p-2' : 'p-4'">
<template x-for="item in menuItems" :key="item.id">
<button
x-show="canView(item.id)"
type="button"
@click="currentView = item.id; refreshIcons();"
:class="(currentView === item.id ? 'sidebar-item active ' : 'sidebar-item ') + (sidebarCollapsed ? 'w-full flex items-center justify-center p-3 rounded-xl' : 'w-full flex items-center gap-3 px-4 py-3 rounded-xl text-left')"
:title="sidebarCollapsed ? item.label : ''"
:aria-label="item.label"
>
<i :data-lucide="item.icon" class="w-4 h-4"></i>
<span x-show="!sidebarCollapsed" class="flex-1 text-sm font-semibold" x-text="item.label"></span>
<span x-show="item.badge && !sidebarCollapsed" class="bg-blue-500 text-white text-[10px] px-2 py-0.5 rounded-full" x-text="item.badge"></span>
</button>
</template>
</nav>

<div class="p-4 border-t border-slate-800">
<div class="flex items-center gap-3 mb-3" :class="sidebarCollapsed ? 'justify-center' : ''">
<div class="w-10 h-10 rounded-full border border-slate-700 bg-blue-600 flex items-center justify-center font-bold" x-text="(currentUser.name || 'U').charAt(0).toUpperCase()"></div>
<div x-show="!sidebarCollapsed" x-transition.opacity class="min-w-0">
<p class="text-sm font-bold" x-text="currentUser.name"></p>
<p class="text-[10px] uppercase tracking-[0.2em] text-slate-400" x-text="currentUser.role"></p>
</div>
</div>
<button @click="logout()" :title="sidebarCollapsed ? 'Logout' : ''" :aria-label="sidebarCollapsed ? 'Logout' : null" :class="sidebarCollapsed ? 'w-full bg-slate-800 hover:bg-slate-700 p-3 rounded-xl transition flex items-center justify-center' : 'w-full bg-slate-800 hover:bg-slate-700 px-4 py-3 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2'">
<i data-lucide="log-out" class="w-4 h-4"></i>
<span x-show="!sidebarCollapsed">Logout</span>
</button>
</div>

</aside>

<main class="flex-1 flex flex-col min-w-0">
<header class="relative z-[100] border-b border-slate-800 bg-slate-950/80 backdrop-blur-xl no-print px-6 py-4">
<div class="flex items-center justify-between gap-4">
<div class="flex items-center gap-4 min-w-0">
<button @click="toggleSidebar()" class="shrink-0 bg-slate-800 hover:bg-slate-700 p-3 rounded-xl transition" :title="sidebarCollapsed ? 'Expand navigation' : 'Collapse navigation'" :aria-label="sidebarCollapsed ? 'Expand navigation' : 'Collapse navigation'">
<i :data-lucide="sidebarCollapsed ? 'panel-left-open' : 'panel-left-close'" class="w-4 h-4"></i>
</button>
<div class="min-w-0">
<p class="text-xs uppercase tracking-[0.3em] text-slate-400">Fleet Overview</p>
<h2 class="text-2xl font-black" x-text="getViewLabel()"></h2>
</div>
</div>
<div class="flex items-center gap-3">
<button @click="toggleTheme()" class="bg-slate-800 hover:bg-slate-700 p-3 rounded-xl transition" :title="lightMode ? 'Switch to dark mode' : 'Switch to light mode'">
<i :data-lucide="lightMode ? 'moon' : 'sun'" class="w-4 h-4"></i>
</button>

<div class="relative">
<button @click="showNotifications = !showNotifications" class="relative bg-slate-800 hover:bg-slate-700 p-3 rounded-xl transition">
<i data-lucide="bell" class="w-4 h-4"></i>
<span x-show="unreadNotifications" class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-red-500 text-[10px] font-bold flex items-center justify-center" x-text="unreadNotifications"></span>
</button>
<div x-show="showNotifications" @click.away="showNotifications = false" x-transition class="notification-panel absolute right-0 top-14 w-80 glass rounded-2xl shadow-2xl border border-slate-700 overflow-hidden z-[200]">
<div class="flex items-center justify-between px-4 py-3 border-b border-slate-700">
<div class="flex items-center gap-2"><p class="font-bold">Notifications</p><span x-show="realtimeTimer !== null" class="text-[10px] text-emerald-500">Live</span></div>
<button @click="markAllRead()" class="text-xs text-blue-500 hover:text-blue-400">Mark all read</button>
</div>
<div class="max-h-80 overflow-y-auto">
<template x-for="notif in visibleNotifications" :key="notif.id">
<button @click="openNotification(notif)" class="w-full text-left px-4 py-3 border-b border-slate-800 hover:bg-slate-900/70 transition" :class="isNotificationRead(notif) ? 'opacity-70' : 'opacity-100'">
<div class="flex items-start justify-between gap-3">
<div class="flex-1">
<p class="font-semibold text-sm" x-text="notif.title"></p>
<p class="text-xs text-slate-400 mt-1" x-text="notif.message"></p>
</div>
<span class="text-[10px] text-slate-500" x-text="notif.time"></span>
</div>
</button>
</template>
</div>
</div>
</div>
</div>
</div>
</header>

<div class="flex-1 overflow-y-auto p-6">

<!-- ==================== DASHBOARD ==================== -->
<div x-show="currentView==='dashboard'" x-cloak class="animate-fade-in">

<div class="grid lg:grid-cols-4 gap-6 mb-8">
<template x-for="stat in stats" :key="stat.label">
<div class="glass p-5 rounded-2xl">
<div class="flex items-center justify-between mb-4">
<div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-500 flex items-center justify-center">
<i :data-lucide="stat.icon" class="w-5 h-5"></i>
</div>
<span class="text-xs font-bold text-emerald-500" x-text="stat.trend"></span>
</div>

<p class="text-sm text-slate-400" x-text="stat.label"></p>
<p class="text-2xl font-black mt-1" x-text="stat.value"></p>
</div>
</template>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-8">
<div class="glass p-6 rounded-2xl lg:col-span-2">
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
<div>
<h3 class="font-black text-lg">Expense Overview</h3>
<p class="text-sm text-slate-400">Approved work-order costs only</p>
</div>
<select x-model="chartPeriod" @change="updateCharts()" class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 text-sm">
<option value="6">Last 6 months</option>
<option value="12">Last 12 months</option>
</select>
</div>
<div class="h-72"><canvas id="expenseChart"></canvas></div>
</div>

<div class="glass p-6 rounded-2xl">
<h3 class="font-black text-lg mb-1">Fleet Status</h3>
<p class="text-sm text-slate-400 mb-4">Current vehicle availability</p>
<div class="h-72"><canvas id="fleetChart"></canvas></div>
</div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
<div class="glass p-6 rounded-2xl">
<div class="flex items-center justify-between mb-4">
<div>
<h3 class="font-black text-lg">Priority Work Orders</h3>
<p class="text-sm text-slate-400">Orders requiring attention</p>
</div>
<button @click="currentView='work-orders'" class="text-blue-500 text-sm font-semibold hover:text-blue-400">View all</button>
</div>
<div class="space-y-3">
<template x-for="wo in recentWorkOrders" :key="wo.id">
<button @click="openModal('viewWorkOrder', wo.id)" class="w-full flex items-center justify-between gap-3 text-left rounded-xl bg-slate-900/50 hover:bg-slate-800/70 p-3 transition">
<div class="min-w-0">
<p class="font-semibold truncate" x-text="wo.id + ' - ' + wo.truck"></p>
<p class="text-xs text-slate-400 truncate" x-text="wo.issue"></p>
</div>
<span class="shrink-0 px-2 py-1 rounded-full text-[10px] font-bold" :class="wo.priority === 'Emergency' ? 'bg-red-500/20 text-red-400' : wo.priority === 'High' ? 'bg-orange-500/20 text-orange-400' : 'bg-blue-500/20 text-blue-400'" x-text="wo.priority"></span>
</button>
</template>
<p x-show="recentWorkOrders.length === 0" class="text-sm text-slate-400">No work orders yet.</p>
</div>
</div>

<div class="glass p-6 rounded-2xl">
<div class="flex items-center justify-between mb-4">
<div>
<h3 class="font-black text-lg">Upcoming Maintenance</h3>
<p class="text-sm text-slate-400">Next scheduled service tasks</p>
</div>
<button @click="currentView='maintenance'" class="text-blue-500 text-sm font-semibold hover:text-blue-400">View schedule</button>
</div>
<div class="space-y-3">
<template x-for="item in upcomingMaintenance" :key="item.id">
<div class="flex items-center justify-between gap-3 rounded-xl bg-slate-900/50 p-3">
<div>
<p class="font-semibold" x-text="item.truck"></p>
<p class="text-xs text-slate-400" x-text="item.type + ' | Due ' + item.dueDate"></p>
</div>
<span class="shrink-0 text-xs font-bold text-amber-400" x-text="item.daysLeft + ' days'"></span>
</div>
</template>
</div>
</div>
</div>
</div>

<!-- ==================== FLEET ==================== -->
<div x-show="currentView==='fleet'" x-cloak class="animate-fade-in">
<div class="flex justify-between items-center mb-6">
<div>
<h2 class="text-3xl font-black">Fleet Vehicles</h2>
<p class="text-slate-400 text-sm">Vehicle availability and maintenance status</p>
</div>
<button @click="openModal('addTruck')" x-show="can('vehicleWrite')" class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
<i data-lucide="plus" class="w-4 h-4"></i>
Add Vehicle
</button>
</div>

<div class="glass p-4 rounded-2xl mb-6 flex flex-wrap gap-4 items-center">
<div class="relative flex-1 min-w-[250px]">
<i data-lucide="search" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
<input x-model="searchQueries.fleet" type="text" placeholder="Search vehicles..." class="w-full bg-slate-900 border border-slate-800 rounded-xl pl-12 pr-4 py-3">
</div>
<select x-model="filterStatus" class="bg-slate-900 border border-slate-800 rounded-xl px-4 py-3">
<option value="">All Statuses</option>
<template x-for="status in vehicleStatuses" :key="status">
<option :value="status" x-text="status"></option>
</template>
</select>
<select x-model="filterType" class="bg-slate-900 border border-slate-800 rounded-xl px-4 py-3">
<option value="">All Types</option>
<template x-for="type in vehicleTypes" :key="type">
<option :value="type" x-text="type"></option>
</template>
</select>
</div>

<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
<template x-for="truck in filteredFleet" :key="truck.id">
<div class="glass p-6 rounded-2xl hover:scale-[1.01] transition-all duration-300 cursor-pointer" @click="openModal('viewVehicle', truck.id)">
<div class="flex justify-between items-start mb-4">
<div>
<h3 class="text-lg font-black" x-text="truck.name"></h3>
<p class="text-xs text-slate-400 font-mono" x-text="truck.plate"></p>
</div>
<span class="px-3 py-1 rounded-full text-xs font-bold" :class="getVehicleStatusClass(truck.status)" x-text="truck.status"></span>
</div>
<div class="space-y-2 text-sm">
<div class="flex justify-between"><span class="text-slate-400">Driver</span><span x-text="truck.driver || 'Unassigned'"></span></div>
<div class="flex justify-between"><span class="text-slate-400">Mileage</span><span x-text="truck.mileage"></span></div>
<div class="flex justify-between"><span class="text-slate-400">Type</span><span x-text="truck.type"></span></div>
<div class="flex justify-between"><span class="text-slate-400">Insurance</span><span :class="truck.insuranceStatus === 'Valid' ? 'text-emerald-500' : 'text-red-500'" x-text="truck.insuranceStatus"></span></div>
</div>
<div class="flex gap-2 mt-4">
<button @click.stop="openModal('addWorkOrder', {truck:truck.name})" x-show="can('workOrderWrite')" class="flex-1 bg-blue-600 hover:bg-blue-700 py-2 rounded-xl text-sm font-bold transition">Create WO</button>
<button @click.stop="openModal('editTruck', {id:truck.id})" x-show="can('vehicleWrite')" class="bg-slate-700 hover:bg-slate-600 px-4 rounded-xl transition" title="Edit vehicle"><i data-lucide="pencil" class="w-4 h-4"></i></button>
<button @click.stop="deleteTruck(truck.id)" x-show="can('vehicleWrite')" class="bg-rose-500/20 text-rose-500 hover:bg-rose-500/30 px-4 rounded-xl transition" title="Delete vehicle"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
</div>
</div>
</template>
</div>
<div x-show="filteredFleet.length === 0" class="glass rounded-2xl p-10 text-center text-slate-400">No vehicles match the selected filters.</div>
</div>

<!-- ==================== WORK ORDERS ==================== -->
<div x-show="currentView==='work-orders'" x-cloak class="animate-fade-in">

<div class="flex justify-between items-center mb-6">

<div>
<h2 class="text-3xl font-black">
Work Orders
</h2>
<p class="text-slate-400 text-sm">
Repair and maintenance tracking
</p>
</div>

<button
@click="openModal('addWorkOrder')"
 x-show="can('workOrderWrite')"
class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl font-bold transition flex items-center gap-2"
>
<i data-lucide="plus" class="w-4 h-4"></i>
New Order
</button>

</div>

<!-- FILTERS -->
<div class="glass p-4 rounded-2xl mb-6 flex flex-wrap gap-4 items-center">
<div class="relative flex-1 min-w-[250px]">
<i data-lucide="search" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
<input x-model="searchQueries.workOrders" type="text" placeholder="Search by ID, truck, issue, or mechanic..." class="w-full bg-slate-900 border border-slate-800 rounded-xl pl-12 pr-4 py-3">
</div>
<label class="text-xs text-slate-400">From<input x-model="filterWOStartDate" type="date" class="block bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 mt-1"></label>
<label class="text-xs text-slate-400">To<input x-model="filterWOEndDate" type="date" class="block bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 mt-1"></label>
<select x-model="filterWOPriority" class="bg-slate-900 border border-slate-800 rounded-xl px-4 py-3">
<option value="">All Priorities</option>
<option value="Emergency">Emergency</option>
<option value="High">High</option>
<option value="Medium">Medium</option>
<option value="Low">Low</option>
</select>
<select x-model="filterWOStatus" class="bg-slate-900 border border-slate-800 rounded-xl px-4 py-3">
<option value="">All Statuses</option>
<template x-for="status in workOrderStatuses" :key="status">
<option :value="status" x-text="status"></option>
</template>
</select>
</div>

<div class="glass rounded-2xl overflow-hidden">

<div class="overflow-x-auto">

<table class="w-full">

<thead class="bg-slate-900">

<tr class="text-left text-xs text-slate-400 uppercase">

<th class="p-5">ID</th>
<th>Date</th>
<th>Truck</th>
<th>Issue</th>
<th>Priority</th>
<th>Mechanic</th>
<th>Status</th>
<th>Approval</th>
<th>Est. Complete</th>
<th>Cost</th>
<th class="no-print"></th>

</tr>

</thead>

<tbody>

<template x-for="wo in filteredWorkOrders" :key="wo.id">

<tr class="border-t border-slate-800 hover:bg-slate-900/30 transition cursor-pointer" @click="viewWorkOrder(wo.id)">

<td class="p-5 text-blue-500 font-mono font-bold" x-text="wo.id"></td>
<td class="text-sm text-slate-400" x-text="workOrderDate(wo) || '—'"></td>

<td x-text="wo.truck"></td>

<td>
<div x-text="wo.issue"></div>
<div class="text-xs text-slate-500" x-text="wo.description?.substring(0, 50) + '...'"></div>
</td>

<td>

<span
class="px-2 py-1 rounded-full text-xs font-bold"
:class="getPriorityClass(wo.priority)"
x-text="wo.priority"
></span>

</td>

<td x-text="wo.mechanic"></td>

<td>

<select
@click.stop
@change="updateWorkOrderStatus(wo.id,$event.target.value)"
 :disabled="!can('workOrderWrite')"
class="bg-transparent text-sm font-bold cursor-pointer"
:class="getStatusTextClass(wo.status)"
>

<template x-for="status in workOrderStatuses" :key="status">
<option :value="status" :selected="wo.status === status" x-text="status"></option>
</template>

</select>

</td>

<td>
<div class="flex items-center gap-2">
<span class="px-2 py-1 rounded-full text-xs font-bold" :class="getApprovalClass(wo)" x-text="getApprovalStatus(wo)"></span>
<button @click.stop="approveWorkOrder(wo.id)" x-show="can('approveWorkOrder') && getApprovalStatus(wo) === 'Pending'" class="text-emerald-500 hover:text-emerald-400 text-xs font-bold">Approve</button>
<button @click.stop="decideWorkOrder(wo.id, 'Rejected')" x-show="can('approveWorkOrder') && getApprovalStatus(wo) === 'Pending'" class="text-rose-500 hover:text-rose-400 text-xs font-bold">Reject</button>
<button @click.stop="decideWorkOrder(wo.id, 'Changes Requested')" x-show="can('approveWorkOrder') && getApprovalStatus(wo) === 'Pending'" class="text-amber-500 hover:text-amber-400 text-xs font-bold">Request changes</button>
</div>
</td>

<td class="text-sm" x-text="wo.estimatedCompletion || 'N/A'"></td>

<td class="font-mono" x-text="formatCurrency(wo.totalCost)"></td>

<td class="no-print">

<button
@click.stop="printWorkOrder(wo.id)"
class="text-blue-500 hover:text-blue-400 mr-2 transition"
title="Print Work Order"
>
<i data-lucide="printer" class="w-4 h-4"></i>
</button>

<button
@click.stop="openModal('editWorkOrder', {id: wo.id})"
 x-show="can('workOrderWrite')"
class="text-amber-500 hover:text-amber-400 mr-2 transition"
title="Edit Work Order"
>
<i data-lucide="edit" class="w-4 h-4"></i>
</button>

<button
@click.stop="deleteWorkOrder(wo.id)"
 x-show="can('workOrderDelete')"
class="text-rose-500 hover:text-rose-400 transition"
title="Delete Work Order"
>
<i data-lucide="trash-2" class="w-4 h-4"></i>
</button>

</td>

</tr>

</template>

</tbody>

</table>

</div>

</div>

</div>

<!-- ==================== MAINTENANCE HISTORY ==================== -->
<div x-show="currentView==='history'" x-cloak class="animate-fade-in">

<div class="flex justify-between items-center mb-6">
<div>
<h2 class="text-3xl font-black">Maintenance History</h2>
<p class="text-slate-400 text-sm">Complete repair and service records</p>
</div>
</div>

<div class="glass p-4 rounded-2xl mb-6 flex flex-wrap gap-4 items-center">
<div class="relative flex-1 min-w-[250px]">
<i data-lucide="search" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
<input x-model="searchQueries.history" type="text" placeholder="Search history..." class="w-full bg-slate-900 border border-slate-800 rounded-xl pl-12 pr-4 py-3">
</div>
<select x-model="filterHistoryTruck" class="bg-slate-900 border border-slate-800 rounded-xl px-4 py-3">
<option value="">All Vehicles</option>
<template x-for="truck in fleet" :key="truck.id">
<option :value="truck.name" x-text="truck.name + ' (' + truck.plate + ')'"></option>
</template>
</select>
<select x-model="filterHistoryType" class="bg-slate-900 border border-slate-800 rounded-xl px-4 py-3">
<option value="">All Types</option>
<option value="Repair">Repair</option>
<option value="Maintenance">Maintenance</option>
<option value="Inspection">Inspection</option>
<option value="Oil Change">Oil Change</option>
<option value="Tire Replacement">Tire Replacement</option>
</select>
</div>

<div class="space-y-4">
<template x-for="record in filteredHistory" :key="record.id">
<div class="glass p-6 rounded-2xl hover:scale-[1.005] transition-all duration-300">
<div class="flex flex-wrap justify-between items-start gap-4 mb-4">
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-full flex items-center justify-center" :class="record.type === 'Repair' ? 'bg-red-500/20 text-red-500' : record.type === 'Maintenance' ? 'bg-blue-500/20 text-blue-500' : 'bg-emerald-500/20 text-emerald-500'">
<i :data-lucide="record.type === 'Repair' ? 'wrench' : record.type === 'Maintenance' ? 'settings' : 'clipboard-check'" class="w-6 h-6"></i>
</div>
<div>
<h3 class="font-bold text-lg" x-text="record.truck + ' - ' + record.type"></h3>
<p class="text-sm text-slate-400" x-text="record.date + ' | ' + record.mechanic"></p>
</div>
</div>
<div class="text-right">
<p class="text-2xl font-black text-emerald-500" x-text="formatCurrency(record.cost)"></p>
<p class="text-xs text-slate-400" x-text="record.workOrderId"></p>
</div>
</div>

<div class="bg-slate-900/50 rounded-xl p-4 mb-4">
<p class="text-sm text-slate-300" x-text="record.description"></p>
</div>

<div class="flex flex-wrap gap-2">
<template x-for="part in record.partsReplaced" :key="part">
<span class="bg-slate-800 px-3 py-1 rounded-full text-xs" x-text="part"></span>
</template>
</div>

<div class="mt-4 pt-4 border-t border-slate-800 flex justify-between items-center">
<div class="text-xs text-slate-400">
<span>Mileage: </span><span class="font-mono" x-text="record.mileageAtService"></span>
<span class="mx-2">|</span>
<span>Next Service: </span><span class="font-mono" x-text="record.nextServiceDue || 'N/A'"></span>
</div>
<button @click="viewWorkOrder(record.workOrderId)" class="text-blue-500 text-sm font-semibold hover:text-blue-400 transition">View Work Order</button>
</div>
</div>
</template>
</div>

</div>

<!-- ==================== INVENTORY ==================== -->
<div x-show="currentView==='inventory'" x-cloak class="animate-fade-in">

<div class="flex justify-between items-center mb-6">
<div>
<h2 class="text-3xl font-black">Parts Inventory</h2>
<p class="text-slate-400 text-sm">Spare parts and supplies tracking</p>
</div>
<button @click="openModal('addPart')" x-show="can('inventoryWrite')" class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
<i data-lucide="plus" class="w-4 h-4"></i>
Add Part
</button>
</div>

<div class="glass p-4 rounded-2xl mb-6 flex flex-wrap gap-4 items-center">
<div class="relative flex-1 min-w-[250px]">
<i data-lucide="search" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
<input x-model="searchQueries.inventory" type="text" placeholder="Search parts..." class="w-full bg-slate-900 border border-slate-800 rounded-xl pl-12 pr-4 py-3">
</div>
<select x-model="filterInventoryCategory" class="bg-slate-900 border border-slate-800 rounded-xl px-4 py-3">
<option value="">All Categories</option>
<template x-for="category in inventoryCategories" :key="category">
<option :value="category" x-text="category"></option>
</template>
</select>
<select x-model="filterStock" class="bg-slate-900 border border-slate-800 rounded-xl px-4 py-3">
<option value="">All Stock Levels</option>
<option value="low">Low Stock</option>
<option value="out">Out of Stock</option>
<option value="good">Good</option>
</select>
<div class="flex items-center gap-2">
<label x-show="can('inventoryWrite')" class="bg-slate-700 hover:bg-slate-600 px-4 py-3 rounded-xl text-sm font-semibold cursor-pointer">
Import Excel
<input type="file" accept=".xlsx,.xls" class="hidden" @change="importInventoryExcel($event)">
</label>
<button @click="downloadInventoryTemplate()" x-show="can('inventoryWrite')" class="bg-slate-700 hover:bg-slate-600 px-4 py-3 rounded-xl text-sm font-semibold">Template</button>
</div>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
<template x-for="part in filteredInventory" :key="part.id">
<div class="glass p-5 rounded-2xl hover:scale-[1.02] transition-all duration-300">
<div class="flex justify-between items-start mb-3">
<div class="bg-slate-800 p-3 rounded-xl">
<i data-lucide="package" class="w-6 h-6 text-blue-500"></i>
</div>
<span class="px-2 py-1 rounded-full text-xs font-bold" :class="part.quantity <= part.minStock ? 'bg-red-500/20 text-red-500' : part.quantity <= part.minStock * 2 ? 'bg-orange-500/20 text-orange-500' : 'bg-emerald-500/20 text-emerald-500'" x-text="part.quantity <= part.minStock ? 'LOW' : part.quantity <= part.minStock * 2 ? 'MEDIUM' : 'GOOD'"></span>
</div>
<h3 class="font-bold mb-1" x-text="part.name"></h3>
<p class="text-xs text-slate-400 mb-3" x-text="part.sku + ' | ' + part.category"></p>
<div class="space-y-2 text-sm">
<div class="flex justify-between">
<span class="text-slate-400">Stock</span>
<span class="font-mono" x-text="part.quantity + ' ' + part.unit"></span>
</div>
<div class="flex justify-between">
<span class="text-slate-400">Min. Stock</span>
<span class="font-mono" x-text="part.minStock + ' ' + part.unit"></span>
</div>
<div class="flex justify-between">
<span class="text-slate-400">Unit Price</span>
<span class="font-mono" x-text="formatCurrency(part.unitPrice)"></span>
</div>
<div class="flex justify-between">
<span class="text-slate-400">Location</span>
<span x-text="part.location"></span>
</div>
</div>
<div class="flex gap-2 mt-4">
<button @click="adjustStock(part.id, 1)" x-show="can('inventoryWrite')" class="flex-1 bg-emerald-600 hover:bg-emerald-700 py-2 rounded-lg text-xs font-bold transition">+ Stock</button>
<button @click="adjustStock(part.id, -1)" x-show="can('inventoryWrite')" class="flex-1 bg-slate-700 hover:bg-slate-600 py-2 rounded-lg text-xs font-bold transition">- Stock</button>
</div>
</div>
</template>
</div>

</div>

<!-- ==================== MECHANICS ==================== -->
<div x-show="currentView==='mechanics'" x-cloak class="animate-fade-in">

<div class="flex justify-between items-center mb-6">
<div>
<h2 class="text-3xl font-black">Technicians</h2>
<p class="text-slate-400 text-sm">Mechanic and technician management</p>
</div>
<button @click="openModal('addMechanic')" x-show="can('mechanicWrite')" class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
<i data-lucide="plus" class="w-4 h-4"></i>
Add Technician
</button>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
<template x-for="mech in mechanics" :key="mech.id">
<div class="glass p-6 rounded-2xl hover:scale-[1.01] transition-all duration-300">
<div class="flex items-center gap-4 mb-4">
<div class="w-16 h-16 rounded-full bg-blue-600 flex items-center justify-center text-xl font-bold" x-text="(mech.name || 'T').charAt(0).toUpperCase()"></div>
<div>
<h3 class="font-bold text-lg" x-text="mech.name"></h3>
<p class="text-sm text-slate-400" x-text="mech.specialization"></p>
<span class="text-xs px-2 py-0.5 rounded-full" :class="mech.status === 'Available' ? 'bg-emerald-500/20 text-emerald-500' : 'bg-orange-500/20 text-orange-500'" x-text="mech.status"></span>
</div>
</div>
<div class="space-y-2 text-sm mb-4">
<div class="flex justify-between">
<span class="text-slate-400">Experience</span>
<span x-text="mech.experience + ' years'"></span>
</div>
<div class="flex justify-between">
<span class="text-slate-400">Phone</span>
<span x-text="mech.phone"></span>
</div>
<div class="flex justify-between">
<span class="text-slate-400">Active WO</span>
<span class="font-bold" x-text="getMechanicActiveWO(mech.name)"></span>
</div>
<div class="flex justify-between">
<span class="text-slate-400">Completed</span>
<span class="font-bold text-emerald-500" x-text="getMechanicCompletedWO(mech.name)"></span>
</div>
</div>
<div class="flex gap-2">
<button @click="openModal('editMechanic', {id: mech.id})" x-show="can('mechanicWrite')" class="flex-1 bg-slate-700 hover:bg-slate-600 py-2 rounded-xl text-sm font-bold transition">Edit</button>
<button @click="deleteMechanic(mech.id)" x-show="can('mechanicWrite')" class="bg-rose-500/20 text-rose-500 hover:bg-rose-500/30 px-4 rounded-xl transition">
<i data-lucide="trash-2" class="w-4 h-4"></i>
</button>
</div>
</div>
</template>
</div>

</div>

<!-- ==================== DRIVERS ==================== -->
<div x-show="currentView==='drivers'" x-cloak class="animate-fade-in">
<div class="flex justify-between items-center mb-6">
<div>
<h2 class="text-3xl font-black">Drivers</h2>
<p class="text-slate-400 text-sm">Driver roster, assignments, and availability</p>
</div>
<button @click="openModal('addDriver')" x-show="can('driverWrite')" class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
<i data-lucide="user-plus" class="w-4 h-4"></i>
Add Driver
</button>
</div>
<div class="grid xl:grid-cols-2 gap-6">
<template x-for="driver in drivers" :key="driver.id">
<div class="glass p-5 rounded-2xl">
<div class="flex items-start justify-between mb-4">
<div>
<h3 class="text-xl font-black" x-text="driver.name"></h3>
<p class="text-xs text-slate-400" x-text="driver.license"></p>
</div>
<span class="px-3 py-1 rounded-full text-xs font-bold" :class="driver.status === 'Available' ? 'bg-emerald-500/20 text-emerald-500' : 'bg-amber-500/20 text-amber-500'" x-text="driver.status"></span>
</div>
<div class="space-y-2 text-sm text-slate-300">
<p><span class="text-slate-400">Phone:</span> <span x-text="driver.phone"></span></p>
<p><span class="text-slate-400">Assigned Truck:</span> <span x-text="driver.assignedTruck || 'Unassigned'"></span></p>
<p><span class="text-slate-400">Route:</span> <span x-text="driver.route || 'N/A'"></span></p>
</div>
<div class="mt-4 flex gap-2">
<button @click="openModal('editDriver', {id: driver.id})" x-show="can('driverWrite')" class="flex-1 bg-slate-700 hover:bg-slate-600 py-2 rounded-xl text-sm font-bold transition">Edit</button>
<button @click="deleteDriver(driver.id)" x-show="can('driverWrite')" class="flex-1 bg-rose-500/20 text-rose-500 hover:bg-rose-500/30 py-2 rounded-xl text-sm font-bold transition">Delete</button>
</div>
</div>
</template>
</div>
<div class="grid xl:grid-cols-3 gap-6 mt-8">
<form @submit.prevent="saveDriverShift()" class="glass p-6 rounded-2xl space-y-3">
<h3 class="font-black text-lg">Record Driver Shift</h3>
<select x-model="driverShiftForm.driverId" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-3" required>
<option value="">Select driver</option>
<template x-for="driver in drivers" :key="driver.id"><option :value="driver.id" x-text="driver.name"></option></template>
</select>
<div class="grid grid-cols-2 gap-3">
<input x-model="driverShiftForm.date" type="date" class="bg-slate-900 border border-slate-800 rounded-xl p-3" required>
<select x-model="driverShiftForm.shift" class="bg-slate-900 border border-slate-800 rounded-xl p-3"><option>Day</option><option>Night</option></select>
</div>
<div class="grid grid-cols-2 gap-3">
<select x-model="driverShiftForm.status" class="bg-slate-900 border border-slate-800 rounded-xl p-3"><option>On Duty</option><option>Off Duty</option></select>
<label class="text-xs text-slate-400">Overtime hours<input x-model.number="driverShiftForm.overtimeHours" type="number" min="0" step="0.25" class="block w-full bg-slate-900 border border-slate-800 rounded-xl p-3 mt-1"></label>
</div>
<button x-show="can('driverWrite')" type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-3 rounded-xl font-bold">Save Shift</button>
</form>
<div class="glass p-6 rounded-2xl xl:col-span-2">
<h3 class="font-black text-lg mb-4">On Duty Today</h3>
<div class="space-y-2">
<template x-for="driver in driversOnDutyToday" :key="driver.id">
<div class="flex justify-between gap-3 bg-slate-900/50 rounded-xl p-3">
<span class="font-semibold" x-text="driver.name"></span>
<span class="text-sm text-slate-400" x-text="(driver.shift || 'Shift not logged') + ' | ' + (driver.assignedTruck || 'No truck assigned')"></span>
</div>
</template>
<p x-show="driversOnDutyToday.length === 0" class="text-sm text-slate-400">No drivers are marked on duty today.</p>
</div>
</div>
</div>
<div class="glass rounded-2xl overflow-hidden mt-6">
<div class="p-5 font-black">Recent Shift and Overtime Log</div>
<div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-900 text-left text-slate-400"><tr><th class="p-4">Date</th><th>Driver</th><th>Shift</th><th>Status</th><th>Overtime</th></tr></thead><tbody>
<template x-for="shift in recentDriverShifts" :key="shift.id"><tr class="border-t border-slate-800"><td class="p-4" x-text="shift.date"></td><td x-text="shift.driverName"></td><td x-text="shift.shift"></td><td x-text="shift.status"></td><td x-text="Number(shift.overtimeHours || 0) + ' hrs'"></td></tr></template>
</tbody></table><p x-show="driverShifts.length === 0" class="p-4 text-sm text-slate-400">No shifts recorded yet.</p></div>
</div>
</div>

<!-- ==================== MAINTENANCE ==================== -->
<div x-show="currentView==='maintenance'" x-cloak class="animate-fade-in">
<div class="flex justify-between items-center mb-6">
<div>
<h2 class="text-3xl font-black">Maintenance Schedule</h2>
<p class="text-slate-400 text-sm">Preventive maintenance tracking and upcoming tasks</p>
</div>
<button @click="openModal('addMaintenanceSchedule')" x-show="can('maintenanceWrite')" class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl font-bold transition flex items-center gap-2">
<i data-lucide="calendar-plus" class="w-4 h-4"></i>
Add Schedule
</button>
</div>
<div class="space-y-4">
<template x-for="item in maintenanceSchedules" :key="item.id">
<div class="glass p-5 rounded-2xl flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
<div>
<p class="text-xl font-black" x-text="item.truck"></p>
<p class="text-sm text-slate-400" x-text="item.type + ' • ' + item.interval"></p>
</div>
<div class="flex flex-wrap items-center gap-3">
<span class="px-3 py-1 rounded-full text-xs font-bold" :class="item.status === 'Due Soon' ? 'bg-amber-500/20 text-amber-500' : 'bg-blue-500/20 text-blue-500'" x-text="item.status"></span>
<span class="text-sm text-slate-300" x-text="'Due: ' + item.dueDate"></span>
<span class="text-sm text-slate-300" x-text="'Assigned: ' + item.assignedTo"></span>
</div>
<div class="flex gap-2">
<button @click="openModal('editMaintenanceSchedule', {id: item.id})" x-show="can('maintenanceWrite')" class="bg-slate-700 hover:bg-slate-600 px-4 py-2 rounded-xl text-sm font-bold transition">Edit</button>
<button @click="deleteMaintenanceSchedule(item.id)" x-show="can('maintenanceWrite')" class="bg-rose-500/20 text-rose-500 hover:bg-rose-500/30 px-4 py-2 rounded-xl text-sm font-bold transition">Delete</button>
</div>
</div>
</template>
</div>
</div>

<!-- ==================== REPORTS ==================== -->
<div x-show="currentView==='reports'" x-cloak class="animate-fade-in">

<div class="flex justify-between items-center mb-6">
<div>
<h2 class="text-3xl font-black">Reports & Analytics</h2>
<p class="text-slate-400 text-sm">Fleet performance and cost analysis</p>
</div>
<div class="flex flex-wrap items-center gap-3">
<label class="text-sm text-slate-400">Report month<input x-model="reportMonth" @change="updateCharts()" type="month" class="block bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 mt-1"></label>
<button @click="exportMonthlyReport()" x-show="can('export')" class="bg-blue-600 hover:bg-blue-700 px-4 py-3 rounded-xl text-sm font-bold">Export Monthly Excel</button>
</div>
</div>

<div class="glass rounded-2xl overflow-hidden mb-8">
<div class="p-5 flex flex-wrap items-center justify-between gap-3">
<div><h3 class="font-black text-lg">Monthly Work Order Details</h3><p class="text-sm text-slate-400" x-text="reportMonth"></p></div>
<span class="text-sm text-slate-400" x-text="monthlyReportWorkOrders.length + ' records | accepted expense ' + formatCurrency(monthlyReportCost)"></span>
</div>
<div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-900 text-left text-slate-400"><tr><th class="p-4">Date</th><th>ID</th><th>Vehicle</th><th>Issue</th><th>Technician</th><th>Status</th><th>Approval</th><th>Quoted Cost</th></tr></thead><tbody>
<template x-for="wo in monthlyReportWorkOrders" :key="wo.id"><tr class="border-t border-slate-800"><td class="p-4" x-text="workOrderDate(wo) || '—'"></td><td x-text="wo.id"></td><td x-text="wo.truck"></td><td x-text="wo.issue"></td><td x-text="wo.mechanic"></td><td x-text="wo.status"></td><td x-text="getApprovalStatus(wo)"></td><td x-text="formatCurrency(workOrderTotal(wo))"></td></tr></template>
</tbody></table><p x-show="monthlyReportWorkOrders.length === 0" class="p-4 text-sm text-slate-400">No dated work orders for this month.</p></div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-8">
<div class="glass p-6 rounded-2xl">
<h3 class="font-black text-lg mb-3">Driver Overtime — <span x-text="reportMonth"></span></h3>
<div class="space-y-2"><template x-for="row in monthlyDriverOvertime" :key="row.name"><div class="flex justify-between gap-3 text-sm"><span x-text="row.name"></span><span class="text-slate-400" x-text="'Day ' + row.dayHours + 'h | Night ' + row.nightHours + 'h'"></span></div></template><p x-show="monthlyDriverOvertime.length === 0" class="text-sm text-slate-400">No driver overtime recorded for this month.</p></div>
</div>
<div class="glass p-6 rounded-2xl">
<h3 class="font-black text-lg mb-3">Monthly Incentives</h3>
<p class="text-2xl font-black text-emerald-500" x-text="formatCurrency(monthlyIncentiveTotal)"></p>
<p class="text-sm text-slate-400">Manually recorded technician incentives.</p>
</div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-8">
<div class="glass p-6 rounded-2xl">
<h3 class="font-black text-lg mb-4">Cost Breakdown by Category</h3>
<div class="h-80">
<canvas id="costBreakdownChart"></canvas>
</div>
</div>
<div class="glass p-6 rounded-2xl">
<h3 class="font-black text-lg mb-4">Work Orders by Priority</h3>
<div class="h-80">
<canvas id="priorityChart"></canvas>
</div>
</div>
</div>

<div class="glass p-6 rounded-2xl mb-8">
<h3 class="font-black text-lg mb-4">Maintenance Cost by Vehicle</h3>
<div class="h-80">
<canvas id="vehicleCostChart"></canvas>
</div>
</div>

<div class="grid xl:grid-cols-3 gap-6 mt-8">
<form @submit.prevent="saveTechnicianIncentive()" class="glass p-6 rounded-2xl space-y-3">
<h3 class="font-black text-lg">Technician Monthly Incentive</h3>
<select x-model="incentiveForm.technician" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-3" required>
<option value="">Select technician</option><template x-for="mech in mechanics" :key="mech.id"><option :value="mech.name" x-text="mech.name"></option></template>
</select>
<input x-model="incentiveForm.month" type="month" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-3" required>
<input x-model.number="incentiveForm.amount" type="number" min="0" step="0.01" placeholder="Incentive amount (₱)" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-3" required>
<input x-model="incentiveForm.notes" placeholder="Notes (optional)" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-3">
<button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-3 rounded-xl font-bold">Save Incentive</button>
</form>
<div class="glass p-6 rounded-2xl xl:col-span-2">
<h3 class="font-black text-lg mb-4">Staff Performance — <span x-text="reportMonth"></span></h3>
<div class="overflow-x-auto"><table class="w-full text-sm"><thead class="text-left text-slate-400"><tr><th class="py-2">Technician</th><th>Completed</th><th>Active</th><th>Labor</th><th>Incentive</th></tr></thead><tbody>
<template x-for="row in monthlyStaffPerformance" :key="row.name"><tr class="border-t border-slate-800"><td class="py-3 font-semibold" x-text="row.name"></td><td x-text="row.completed"></td><td x-text="row.active"></td><td x-text="formatCurrency(row.laborCost)"></td><td x-text="formatCurrency(row.incentive)"></td></tr></template>
</tbody></table></div>
</div>
</div>

<div x-show="can('export')" class="glass rounded-2xl p-6 mt-8 space-y-4">
<div>
<h3 class="font-black text-lg">Data Backup & Restore</h3>
<p class="text-sm text-slate-400">Backups contain application records, not user accounts. Restoring replaces shared records but preserves all accounts.</p>
</div>
<div class="flex flex-wrap items-end gap-3">
<button @click="downloadBackup()" class="bg-blue-600 hover:bg-blue-700 px-4 py-3 rounded-xl text-sm font-bold">Download Backup</button>
<label class="text-sm text-slate-400">Choose backup JSON<input type="file" accept=".json,application/json" @change="selectRestoreBackup($event)" class="block mt-2 text-sm"></label>
<input x-model="restoreConfirmation" placeholder="Type RESTORE FLEETFIX DATA" class="min-w-[260px] bg-slate-900 border border-slate-800 rounded-xl px-3 py-3 text-sm">
<button @click="restoreBackup()" :disabled="!restoreBackupData || restoreConfirmation !== 'RESTORE FLEETFIX DATA'" class="bg-rose-600 hover:bg-rose-700 disabled:opacity-40 disabled:cursor-not-allowed px-4 py-3 rounded-xl text-sm font-bold">Restore Backup</button>
</div>
<p x-show="restoreBackupData" class="text-sm text-amber-400">Backup file loaded. Restore requires the exact confirmation phrase and replaces current application records.</p>
</div>

<div class="grid lg:grid-cols-3 gap-6">
<div class="glass p-6 rounded-2xl">
<h3 class="font-bold mb-4">Top Mechanics</h3>
<div class="space-y-3">
<template x-for="mech in topMechanics" :key="mech.name">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-blue-500/20 text-blue-500 flex items-center justify-center text-xs font-bold" x-text="mech.name.charAt(0)"></div>
<span class="text-sm" x-text="mech.name"></span>
</div>
<span class="text-sm font-bold text-emerald-500" x-text="formatCurrency(mech.totalCost)"></span>
</div>
</template>
</div>
</div>

<div class="glass p-6 rounded-2xl">
<h3 class="font-bold mb-4">Most Repaired Vehicles</h3>
<div class="space-y-3">
<template x-for="truck in mostRepaired" :key="truck.name">
<div class="flex items-center justify-between">
<span class="text-sm" x-text="truck.name"></span>
<span class="text-sm font-bold" x-text="truck.count + ' WO'"></span>
</div>
</template>
</div>
</div>

<div class="glass p-6 rounded-2xl">
<h3 class="font-bold mb-4">Common Issues</h3>
<div class="space-y-3">
<template x-for="issue in commonIssues" :key="issue.name">
<div class="flex items-center justify-between">
<span class="text-sm" x-text="issue.name"></span>
<span class="text-sm font-bold" x-text="issue.count + ' times'"></span>
</div>
</template>
</div>
</div>
</div>

</div>

<div x-show="currentView==='user-history'" x-cloak class="animate-fade-in">
<div class="mb-6"><h2 class="text-3xl font-black">User History</h2><p class="text-slate-400 text-sm">Record of changes made by signed-in users.</p></div>
<div class="glass rounded-2xl overflow-hidden"><div class="overflow-x-auto"><table class="w-full text-sm"><thead class="bg-slate-900 text-left text-slate-400"><tr><th class="p-4">When</th><th>User</th><th>Action</th><th>Record</th></tr></thead><tbody>
<template x-for="entry in recentUserHistory" :key="entry.id"><tr class="border-t border-slate-800"><td class="p-4" x-text="entry.createdAt"></td><td x-text="entry.userName + ' (' + entry.role + ')'"></td><td x-text="entry.action"></td><td x-text="entry.recordType + ' ' + entry.recordId"></td></tr></template>
</tbody></table><p x-show="userHistory.length === 0" class="p-5 text-sm text-slate-400">No user changes have been recorded yet.</p></div></div>
</div>

<!-- ==================== USER MANAGEMENT ==================== -->
<div x-show="currentView==='users'" x-cloak class="animate-fade-in">
<div class="mb-6">
<h2 class="text-3xl font-black">User Management</h2>
<p class="text-slate-400 text-sm">Create and manage sign-in accounts for your team.</p>
</div>

<div class="grid xl:grid-cols-3 gap-6">
<form @submit.prevent="createUser()" class="glass p-6 rounded-2xl space-y-4 xl:col-span-1">
<h3 class="font-black text-lg">Add a user</h3>
<input x-model="userForm.name" type="text" placeholder="Display name" maxlength="80" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<input x-model="userForm.username" type="text" placeholder="Username" minlength="3" maxlength="32" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<input x-model="userForm.password" type="password" placeholder="Temporary password (12+ characters)" minlength="12" maxlength="200" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<select x-model="userForm.role" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="Staff">Staff</option>
<option value="Owner">Owner</option>
<option value="Admin">Admin</option>
</select>
<button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-3 rounded-xl font-bold">Create Account</button>
<p class="text-xs text-slate-400">Passwords must be at least 12 characters. Share temporary passwords privately.</p>
</form>

<div class="glass p-6 rounded-2xl xl:col-span-2">
<div class="flex items-center justify-between mb-4">
<h3 class="font-black text-lg">Accounts</h3>
<button type="button" @click="loadUsers()" class="text-sm text-blue-400 hover:text-blue-300">Refresh</button>
</div>
<div class="space-y-3">
<template x-for="account in users" :key="account.id">
<div class="flex items-center justify-between gap-4 rounded-xl bg-slate-900/50 p-4">
<div class="min-w-0">
<p class="font-semibold truncate" x-text="account.name"></p>
<p class="text-xs text-slate-400" x-text="account.username + ' | ' + account.role"></p>
</div>
<button type="button" x-show="Number(account.id) !== Number(currentUser.id)" @click="deleteUser(account)" class="shrink-0 text-sm text-red-400 hover:text-red-300">Remove</button>
</div>
</template>
<p x-show="users.length === 0" class="text-sm text-slate-400">No accounts found.</p>
</div>
</div>
</div>
</div>

</div>

</main>

</div>

<!-- ==================== MODALS ==================== -->
<div x-show="modal.show" x-cloak class="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-6 no-print" @click.self="closeModal()">

<div class="glass w-full max-w-2xl rounded-3xl overflow-hidden max-h-[90vh] overflow-y-auto animate-slide-in">

<div class="p-6 border-b border-slate-800 flex justify-between items-center sticky top-0 glass z-10">
<h3 class="text-xl font-black" x-text="modal.title"></h3>
<button @click="closeModal()" class="hover:bg-slate-800 p-2 rounded-lg transition">
<i data-lucide="x" class="w-5 h-5"></i>
</button>
</div>

<div class="p-6">

<!-- ADD/EDIT TRUCK -->
<template x-if="modal.type==='addTruck' || modal.type==='editTruck'">
<form @submit.prevent="saveTruck()" class="space-y-4">
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.truck.name" placeholder="Vehicle Name *" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<input x-model="formData.truck.plate" placeholder="Plate Number *" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
</div>
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.truck.brand" placeholder="Brand *" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<select x-model="formData.truck.type" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Select Type</option>
<template x-for="type in vehicleTypes" :key="type">
<option :value="type" x-text="type"></option>
</template>
</select>
</div>
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.truck.vin" placeholder="VIN Number" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<input x-model="formData.truck.mileage" placeholder="Mileage" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
</div>
<div class="grid md:grid-cols-2 gap-4">
<select x-model="formData.truck.fuelType" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Fuel Type</option>
<option>Diesel</option>
<option>Gasoline</option>
<option>Electric</option>
<option>Hybrid</option>
</select>
<input x-model="formData.truck.driver" placeholder="Driver Assigned" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
</div>
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.truck.registrationExpiry" type="date" placeholder="Registration Expiry" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<select x-model="formData.truck.insuranceStatus" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Insurance Status</option>
<option>Valid</option>
<option>Expired</option>
<option>Pending</option>
</select>
</div>
<select x-model="formData.truck.status" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Select Status</option>
<template x-for="status in vehicleStatuses" :key="status">
<option :value="status" x-text="status"></option>
</template>
</select>
<button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-4 rounded-xl font-bold transition">
<span x-text="modal.type === 'editTruck' ? 'Update Vehicle' : 'Save Vehicle'"></span>
</button>
</form>
</template>

<!-- ADD/EDIT WORK ORDER -->
<template x-if="modal.type==='addWorkOrder' || modal.type==='editWorkOrder'">
<form @submit.prevent="saveWorkOrder()" class="space-y-4">
<select x-model="formData.workOrder.truck" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<option value="">Select Truck *</option>
<template x-for="truck in fleet" :key="truck.id">
<option :value="truck.name" x-text="truck.name + ' (' + truck.plate + ')'"></option>
</template>
</select>
<input x-model="formData.workOrder.issue" placeholder="Issue / Problem *" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<textarea x-model="formData.workOrder.description" placeholder="Detailed Description" rows="3" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4"></textarea>
<div class="grid md:grid-cols-2 gap-4">
<select x-model="formData.workOrder.priority" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Priority *</option>
<option>Emergency</option>
<option>High</option>
<option>Medium</option>
<option>Low</option>
</select>
<select x-model="formData.workOrder.mechanic" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Assign Mechanic</option>
<template x-for="mech in mechanics" :key="mech.id">
<option :value="mech.name" x-text="mech.name + ' (' + mech.specialization + ')'"></option>
</template>
</select>
</div>
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.workOrder.laborCost" type="number" placeholder="Labor Cost (₱)" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<input x-model="formData.workOrder.partsCost" type="number" placeholder="Parts Cost (₱)" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
</div>
<input x-model="formData.workOrder.estimatedCompletion" type="date" placeholder="Estimated Completion" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<select x-model="formData.workOrder.status" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Status</option>
<template x-for="status in workOrderStatuses" :key="status">
<option :value="status" x-text="status"></option>
</template>
</select>
<button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-4 rounded-xl font-bold transition">
<span x-text="modal.type === 'editWorkOrder' ? 'Update Work Order' : (can('approveWorkOrder') ? 'Create Work Order' : 'Submit for Approval')"></span>
</button>
</form>
</template>

<!-- ADD PART -->
<template x-if="modal.type==='addPart'">
<form @submit.prevent="savePart()" class="space-y-4">
<input x-model="formData.part.name" placeholder="Part Name *" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.part.sku" placeholder="SKU / Part Number *" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<select x-model="formData.part.category" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Category</option>
<option>Engine</option>
<option>Brakes</option>
<option>Tires</option>
<option>Electrical</option>
<option>Filters</option>
<option>Fluids</option>
<option>Body Parts</option>
<option>Other</option>
</select>
</div>
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.part.quantity" type="number" placeholder="Quantity *" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<input x-model="formData.part.minStock" type="number" placeholder="Min Stock Level *" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
</div>
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.part.unitPrice" type="number" placeholder="Unit Price (₱)" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<input x-model="formData.part.unit" placeholder="Unit (pcs, liters, etc.)" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
</div>
<input x-model="formData.part.location" placeholder="Storage Location" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-4 rounded-xl font-bold transition">Save Part</button>
</form>
</template>

<!-- ADD MECHANIC -->
<template x-if="modal.type==='addMechanic' || modal.type==='editMechanic'">
<form @submit.prevent="saveMechanic()" class="space-y-4">
<input x-model="formData.mechanic.name" placeholder="Full Name *" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<input x-model="formData.mechanic.specialization" placeholder="Specialization" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.mechanic.phone" placeholder="Phone Number" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<input x-model="formData.mechanic.experience" type="number" placeholder="Years of Experience" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
</div>
<select x-model="formData.mechanic.status" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Status</option>
<option>Available</option>
<option>Busy</option>
<option>Off Duty</option>
</select>
<button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-4 rounded-xl font-bold transition">
<span x-text="modal.type === 'editMechanic' ? 'Update Technician' : 'Save Technician'"></span>
</button>
</form>
</template>

<!-- ADD/EDIT DRIVER -->
<template x-if="modal.type==='addDriver' || modal.type==='editDriver'">
<form @submit.prevent="saveDriver()" class="space-y-4">
<input x-model="formData.driver.name" placeholder="Driver Name *" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.driver.phone" placeholder="Phone Number" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<input x-model="formData.driver.license" placeholder="License Number" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
</div>
<div class="grid md:grid-cols-2 gap-4">
<select x-model="formData.driver.status" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Status</option>
<option>Available</option>
<option>On Duty</option>
<option>Off Duty</option>
</select>
<select x-model="formData.driver.assignedTruck" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Assign Truck</option>
<template x-for="truck in fleet" :key="truck.id">
<option :value="truck.name" x-text="truck.name"></option>
</template>
</select>
</div>
<input x-model="formData.driver.route" placeholder="Route / District" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-4 rounded-xl font-bold transition">
<span x-text="modal.type === 'editDriver' ? 'Update Driver' : 'Save Driver'"></span>
</button>
</form>
</template>

<!-- ADD/EDIT MAINTENANCE SCHEDULE -->
<template x-if="modal.type==='addMaintenanceSchedule' || modal.type==='editMaintenanceSchedule'">
<form @submit.prevent="saveMaintenanceSchedule()" class="space-y-4">
<select x-model="formData.maintenanceSchedule.truck" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<option value="">Select Truck *</option>
<template x-for="truck in fleet" :key="truck.id">
<option :value="truck.name" x-text="truck.name"></option>
</template>
</select>
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.maintenanceSchedule.type" placeholder="Maintenance Type" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<input x-model="formData.maintenanceSchedule.interval" placeholder="Interval (e.g. 3,000 km)" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
</div>
<div class="grid md:grid-cols-2 gap-4">
<input x-model="formData.maintenanceSchedule.dueDate" type="date" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4" required>
<select x-model="formData.maintenanceSchedule.status" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<option value="">Status</option>
<option>Scheduled</option>
<option>Due Soon</option>
<option>Upcoming</option>
</select>
</div>
<input x-model="formData.maintenanceSchedule.assignedTo" placeholder="Assigned Technician" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-4">
<button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 py-4 rounded-xl font-bold transition">
<span x-text="modal.type === 'editMaintenanceSchedule' ? 'Update Schedule' : 'Save Schedule'"></span>
</button>
</form>
</template>

<!-- VIEW WORK ORDER DETAILS -->
<template x-if="modal.type==='viewWorkOrder' && selectedWorkOrder">
<div class="space-y-6">
<div class="flex justify-between items-start">
<div>
<h2 class="text-2xl font-black" x-text="selectedWorkOrder.id"></h2>
<p class="text-slate-400" x-text="selectedWorkOrder.truck"></p>
</div>
<span class="px-4 py-2 rounded-full text-sm font-bold" :class="getPriorityClass(selectedWorkOrder.priority)" x-text="selectedWorkOrder.priority"></span>
</div>

<div class="grid md:grid-cols-2 gap-4">
<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400 uppercase">Issue</p>
<p class="font-semibold" x-text="selectedWorkOrder.issue"></p>
</div>
<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400 uppercase">Status</p>
<p class="font-semibold" x-text="selectedWorkOrder.status"></p>
</div>
<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400 uppercase">Approval</p>
<p class="font-semibold" :class="getApprovalClass(selectedWorkOrder)" x-text="getApprovalStatus(selectedWorkOrder)"></p>
<p x-show="selectedWorkOrder.approvalNote" class="text-sm text-slate-400 mt-2" x-text="selectedWorkOrder.approvalNote"></p>
</div>
<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400 uppercase">Mechanic</p>
<p class="font-semibold" x-text="selectedWorkOrder.mechanic"></p>
</div>
<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400 uppercase">Est. Completion</p>
<p class="font-semibold" x-text="selectedWorkOrder.estimatedCompletion || 'Not set'"></p>
</div>
</div>

<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400 uppercase mb-2">Description</p>
<p class="text-sm" x-text="selectedWorkOrder.description || 'No description provided.'"></p>
</div>

<div class="grid md:grid-cols-3 gap-4">
<div class="bg-slate-900/50 p-4 rounded-xl text-center">
<p class="text-xs text-slate-400">Labor Cost</p>
<p class="text-xl font-black text-blue-500" x-text="formatCurrency(selectedWorkOrder.laborCost || 0)"></p>
</div>
<div class="bg-slate-900/50 p-4 rounded-xl text-center">
<p class="text-xs text-slate-400">Parts Cost</p>
<p class="text-xl font-black text-amber-500" x-text="formatCurrency(selectedWorkOrder.partsCost || 0)"></p>
</div>
<div class="bg-slate-900/50 p-4 rounded-xl text-center">
<p class="text-xs text-slate-400">Total Cost</p>
<p class="text-xl font-black text-emerald-500" x-text="formatCurrency(selectedWorkOrder.totalCost || 0)"></p>
</div>
</div>

<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400 uppercase mb-3">Activity Timeline</p>
<div class="space-y-3">
<template x-for="event in workOrderTimeline.filter(item => item.workOrderId === selectedWorkOrder.id)" :key="event.id">
<div class="border-l-2 border-blue-500 pl-3">
<p class="text-sm font-semibold" x-text="event.message"></p>
<p class="text-xs text-slate-400" x-text="event.createdAt"></p>
</div>
</template>
<template x-if="workOrderTimeline.filter(item => item.workOrderId === selectedWorkOrder.id).length === 0">
<p class="text-sm text-slate-400">No timeline activity for this work order.</p>
</template>
</div>
</div>

<div class="flex flex-wrap gap-3">
<button @click="printWorkOrder(selectedWorkOrder.id)" class="flex-1 min-w-[130px] bg-blue-600 hover:bg-blue-700 py-3 rounded-xl font-bold transition flex items-center justify-center gap-2">
<i data-lucide="printer" class="w-4 h-4"></i>
Print Work Order
</button>
<button @click="approveWorkOrder(selectedWorkOrder.id)" x-show="can('approveWorkOrder') && getApprovalStatus(selectedWorkOrder) === 'Pending'" class="flex-1 min-w-[130px] bg-emerald-600 hover:bg-emerald-700 py-3 rounded-xl font-bold transition">Approve Request</button>
<button @click="decideWorkOrder(selectedWorkOrder.id, 'Rejected')" x-show="can('approveWorkOrder') && getApprovalStatus(selectedWorkOrder) === 'Pending'" class="flex-1 min-w-[130px] bg-rose-600 hover:bg-rose-700 py-3 rounded-xl font-bold transition">Reject</button>
<button @click="decideWorkOrder(selectedWorkOrder.id, 'Changes Requested')" x-show="can('approveWorkOrder') && getApprovalStatus(selectedWorkOrder) === 'Pending'" class="flex-1 min-w-[130px] bg-amber-600 hover:bg-amber-700 py-3 rounded-xl font-bold transition">Request Changes</button>
<button @click="openModal('editWorkOrder', {id: selectedWorkOrder.id})" x-show="can('workOrderWrite')" class="flex-1 min-w-[130px] bg-amber-600 hover:bg-amber-700 py-3 rounded-xl font-bold transition flex items-center justify-center gap-2">
<i data-lucide="edit" class="w-4 h-4"></i>
Edit
</button>
</div>
</div>
</template>

<!-- VIEW VEHICLE DETAILS -->
<template x-if="modal.type==='viewVehicle' && selectedVehicle">
<div class="space-y-6">
<div class="flex justify-between items-start">
<div>
<h2 class="text-2xl font-black" x-text="selectedVehicle.name"></h2>
<p class="text-slate-400 font-mono" x-text="selectedVehicle.plate"></p>
</div>
<span class="px-4 py-2 rounded-full text-sm font-bold" :class="getVehicleStatusClass(selectedVehicle.status)" x-text="selectedVehicle.status"></span>
</div>

<div class="grid md:grid-cols-3 gap-4">
<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400">Brand / Model</p>
<p class="font-semibold" x-text="selectedVehicle.brand + ' / ' + selectedVehicle.type"></p>
</div>
<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400">VIN</p>
<p class="font-mono text-sm" x-text="selectedVehicle.vin"></p>
</div>
<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400">Mileage</p>
<p class="font-mono" x-text="selectedVehicle.mileage"></p>
</div>
<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400">Driver</p>
<p class="font-semibold" x-text="selectedVehicle.driver || 'Unassigned'"></p>
</div>
<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400">Fuel Type</p>
<p class="font-semibold" x-text="selectedVehicle.fuelType"></p>
</div>
<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400">Insurance</p>
<p class="font-semibold" :class="selectedVehicle.insuranceStatus === 'Valid' ? 'text-emerald-500' : 'text-red-500'" x-text="selectedVehicle.insuranceStatus"></p>
</div>
</div>

<div class="bg-slate-900/50 p-4 rounded-xl">
<p class="text-xs text-slate-400 mb-2">Registration Expires</p>
<p class="font-semibold" x-text="selectedVehicle.registrationExpiry || 'Not set'"></p>
</div>

<div class="flex gap-3">
<button @click="openModal('addWorkOrder',{truck:selectedVehicle.name})" x-show="can('workOrderWrite')" class="flex-1 bg-blue-600 hover:bg-blue-700 py-3 rounded-xl font-bold transition">Create Work Order</button>
<button @click="viewVehicleHistory(selectedVehicle.id)" class="flex-1 bg-slate-700 hover:bg-slate-600 py-3 rounded-xl font-bold transition">View History</button>
<button @click="openModal('editTruck', {id: selectedVehicle.id})" x-show="can('vehicleWrite')" class="flex-1 bg-amber-600 hover:bg-amber-700 py-3 rounded-xl font-bold transition">Edit Vehicle</button>
</div>
</div>
</template>

<!-- VIEW VEHICLE HISTORY TIMELINE -->
<template x-if="modal.type==='viewHistory' && selectedVehicle">
<div class="space-y-6">
<h2 class="text-2xl font-black" x-text="selectedVehicle.name + ' - Maintenance History'"></h2>

<div class="relative">
<div class="absolute left-6 top-0 bottom-0 w-0.5 bg-slate-700"></div>
<div class="space-y-6">
<template x-for="record in getVehicleHistory(selectedVehicle.id)" :key="record.id">
<div class="flex gap-4 animate-fade-in">
<div class="w-12 flex-shrink-0 flex justify-center">
<div class="timeline-dot" :class="record.type === 'Repair' ? 'bg-red-500' : record.type === 'Maintenance' ? 'bg-blue-500' : 'bg-emerald-500'"></div>
</div>
<div class="glass p-4 rounded-xl flex-1">
<div class="flex justify-between items-start mb-2">
<div>
<h4 class="font-bold" x-text="record.type + ' - ' + record.workOrderId"></h4>
<p class="text-xs text-slate-400" x-text="record.date + ' | ' + record.mechanic"></p>
</div>
<span class="text-emerald-500 font-bold" x-text="formatCurrency(record.cost)"></span>
</div>
<p class="text-sm text-slate-300 mb-2" x-text="record.description"></p>
<div class="flex flex-wrap gap-1">
<template x-for="part in record.partsReplaced" :key="part">
<span class="bg-slate-800 px-2 py-0.5 rounded text-xs" x-text="part"></span>
</template>
</div>
</div>
</div>
</template>
<template x-if="getVehicleHistory(selectedVehicle.id).length === 0">
<div class="text-center py-8 text-slate-400">
<i data-lucide="inbox" class="w-12 h-12 mx-auto mb-2 opacity-50"></i>
<p>No maintenance history found for this vehicle.</p>
</div>
</template>
</div>
</div>
</div>
</template>

</div>

</div>

</div>

<!-- ==================== PRINT WORK ORDER ==================== -->
<div x-show="printWorkOrderData" x-cloak class="fixed inset-0 bg-white z-[9999] overflow-auto print-only" style="display: none;">
<div class="max-w-4xl mx-auto p-8">
<div id="printArea" class="print-only">
<div class="border-2 border-slate-900 p-8">
<div class="flex justify-between items-start mb-8 border-b-2 border-slate-900 pb-4">
<div>
<h1 class="text-3xl font-black">FleetFix Pro</h1>
<p class="text-sm">Truck Work Order System</p>
<p class="text-xs text-slate-500 mt-1">123 Logistics Ave, Industrial District</p>
<p class="text-xs text-slate-500">Tel: (02) 8123-4567 | fleetfix@example.com</p>
</div>
<div class="text-right">
<h2 class="text-2xl font-black">WORK ORDER</h2>
<p class="text-xl font-mono font-bold" x-text="printWorkOrderData?.id"></p>
<p class="text-sm mt-1" x-text="'Date: ' + new Date().toLocaleDateString()"></p>
</div>
</div>

<div class="grid grid-cols-2 gap-8 mb-8">
<div>
<h3 class="font-bold border-b border-slate-300 mb-2">VEHICLE INFORMATION</h3>
<p class="text-sm"><strong>Truck:</strong> <span x-text="printWorkOrderData?.truck"></span></p>
<p class="text-sm"><strong>Plate:</strong> <span x-text="getTruckPlate(printWorkOrderData?.truck)"></span></p>
<p class="text-sm"><strong>VIN:</strong> <span x-text="getTruckVIN(printWorkOrderData?.truck)"></span></p>
</div>
<div>
<h3 class="font-bold border-b border-slate-300 mb-2">WORK ORDER DETAILS</h3>
<p class="text-sm"><strong>Priority:</strong> <span x-text="printWorkOrderData?.priority"></span></p>
<p class="text-sm"><strong>Status:</strong> <span x-text="printWorkOrderData?.status"></span></p>
<p class="text-sm"><strong>Mechanic:</strong> <span x-text="printWorkOrderData?.mechanic"></span></p>
<p class="text-sm"><strong>Est. Completion:</strong> <span x-text="printWorkOrderData?.estimatedCompletion || 'TBD'"></span></p>
</div>
</div>

<div class="mb-8">
<h3 class="font-bold border-b border-slate-300 mb-2">ISSUE DESCRIPTION</h3>
<p class="text-sm bg-slate-100 p-3 rounded" x-text="printWorkOrderData?.issue"></p>
<p class="text-sm mt-2 bg-slate-100 p-3 rounded" x-text="printWorkOrderData?.description || 'No additional details provided.'"></p>
</div>

<div class="mb-8">
<h3 class="font-bold border-b border-slate-300 mb-2">REPAIR CHECKLIST</h3>
<div class="grid grid-cols-2 gap-2 text-sm">
<div class="flex items-center gap-2"><div class="w-4 h-4 border border-slate-400"></div> Initial Inspection</div>
<div class="flex items-center gap-2"><div class="w-4 h-4 border border-slate-400"></div> Parts Ordered</div>
<div class="flex items-center gap-2"><div class="w-4 h-4 border border-slate-400"></div> Repair Completed</div>
<div class="flex items-center gap-2"><div class="w-4 h-4 border border-slate-400"></div> Quality Check</div>
<div class="flex items-center gap-2"><div class="w-4 h-4 border border-slate-400"></div> Test Drive</div>
<div class="flex items-center gap-2"><div class="w-4 h-4 border border-slate-400"></div> Final Approval</div>
</div>
</div>

<div class="mb-8">
<h3 class="font-bold border-b border-slate-300 mb-2">COST BREAKDOWN</h3>
<table class="w-full text-sm">
<tr class="border-b"><td class="py-2">Labor Cost</td><td class="text-right font-mono" x-text="formatCurrency(printWorkOrderData?.laborCost || 0)"></td></tr>
<tr class="border-b"><td class="py-2">Parts Cost</td><td class="text-right font-mono" x-text="formatCurrency(printWorkOrderData?.partsCost || 0)"></td></tr>
<tr class="border-b-2 border-slate-900 font-bold"><td class="py-2">TOTAL</td><td class="text-right font-mono text-lg" x-text="formatCurrency(printWorkOrderData?.totalCost || 0)"></td></tr>
</table>
</div>

<div class="grid grid-cols-3 gap-8 mt-12">
<div class="text-center">
<div class="border-t border-slate-900 pt-2">
<p class="text-xs">Mechanic Signature</p>
<p class="text-sm font-semibold" x-text="printWorkOrderData?.mechanic"></p>
</div>
</div>
<div class="text-center">
<div class="border-t border-slate-900 pt-2">
<p class="text-xs">Supervisor Approval</p>
<p class="text-sm font-semibold">Fleet Manager</p>
</div>
</div>
<div class="text-center">
<div class="border-t border-slate-900 pt-2">
<p class="text-xs">Date Completed</p>
<p class="text-sm font-semibold">_____________</p>
</div>
</div>
</div>

<div class="mt-8 text-center text-xs text-slate-500">
<p>This work order is generated by FleetFix Pro System</p>
<p>Document ID: <span x-text="printWorkOrderData?.id + '-' + Date.now()"></span></p>
</div>
</div>
</div>
</div>
<div class="no-print text-center mt-4">
<button onclick="window.print()" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold">Print / Save as PDF</button>
<button @click="printWorkOrderData = null" class="bg-slate-600 text-white px-8 py-3 rounded-xl font-bold ml-2">Close</button>
</div>
</div>

<!-- TOAST -->
<div x-show="notification.show" x-transition class="fixed bottom-6 right-6 bg-emerald-500 px-6 py-4 rounded-2xl shadow-2xl z-[999] no-print">
<div class="flex items-center gap-3">
<i data-lucide="check-circle" class="w-5 h-5"></i>
<p class="font-bold" x-text="notification.message"></p>
</div>
</div>

<script>
let fleetPersistenceQueue = Promise.resolve();

function localDateString(){
const now = new Date();
return new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0,10);
}

function fleetApp(){

return{

lightMode: false,
sidebarCollapsed: false,

isAuthenticated: false,
setupRequired: false,
serverReady: false,
serverBusy: false,
serverError: '',
stateRevision: 0,
persistenceConflict: false,
localWriteVersion: 0,
realtimeTimer: null,
realtimeSyncing: false,
realtimeSyncFailures: 0,
loginIntroPlaying: false,
loginCardVisible: false,
loginAnimationId: 0,

loginForm: {
name: '',
username: '',
password: ''
},

loginError: '',
users: [],
userForm: {name:'', username:'', password:'', role:'Staff'},

rolePermissions: {
Admin: {
views:['dashboard','fleet','work-orders','history','inventory','mechanics','reports','drivers','maintenance','user-history'],
actions:['vehicleWrite','workOrderWrite','workOrderDelete','inventoryWrite','mechanicWrite','approveWorkOrder','export','driverWrite','maintenanceWrite']
},
Staff: {
views:['dashboard','fleet','work-orders','history','inventory','mechanics','drivers','maintenance'],
actions:['workOrderWrite','inventoryWrite','driverWrite','maintenanceWrite']
},
Owner: {
views:['dashboard','fleet','work-orders','history','reports','drivers','maintenance','user-history'],
actions:['approveWorkOrder','export','vehicleWrite','workOrderWrite','workOrderDelete','inventoryWrite','mechanicWrite','driverWrite','maintenanceWrite']
}
},

currentView:'dashboard',

notification:{
show:false,
message:''
},

chartInstances:{
expense:null,
fleet:null,
costBreakdown:null,
priority:null,
vehicleCost:null
},

chartInitializing: false,

chartPeriod: '6',

modal:{
show:false,
type:'',
title:'',
data: null
},

showNotifications: false,

printWorkOrderData: null,

selectedWorkOrder: null,
selectedVehicle: null,

currentUser: {
id: 0,
name: '',
username: '',
role: ''
},

menuItems:[
{id:'dashboard',label:'Dashboard',icon:'layout-dashboard'},
{id:'fleet',label:'Fleet',icon:'truck'},
{id:'work-orders',label:'Work Orders',icon:'wrench'},
{id:'history',label:'History',icon:'history'},
{id:'inventory',label:'Inventory',icon:'package'},
{id:'mechanics',label:'Technicians',icon:'users'},
{id:'drivers',label:'Drivers',icon:'user-circle'},
{id:'maintenance',label:'Maintenance',icon:'calendar-check'},
{id:'reports',label:'Reports',icon:'bar-chart-3'},
{id:'user-history',label:'User History',icon:'history'},
{id:'users',label:'User Management',icon:'user-cog'}
],

stats:[
{label:'Total Fleet',value:'0',icon:'truck',trend:'+0%'},
{label:'Work Orders',value:'0',icon:'activity',trend:'+0%'},
{label:'Under Repair',value:'0',icon:'wrench',trend:'+0%'},
{label:'Monthly Expenses',value:'₱0',icon:'dollar-sign',trend:'+0%'}
],

searchQueries:{
fleet:'',
workOrders:'',
history:'',
inventory:''
},

filterStatus: '',
filterType: '',
filterWOPriority: '',
filterWOStatus: '',
filterWOStartDate: '',
filterWOEndDate: '',
filterHistoryTruck: '',
filterHistoryType: '',
filterStock: '',
filterInventoryCategory: '',
reportMonth: localDateString().slice(0,7),
restoreConfirmation:'',
restoreBackupData:null,
driverShiftForm: {
driverId:'',
date:localDateString(),
shift:'Day',
status:'On Duty',
overtimeHours:0
},
incentiveForm: {
technician:'',
month:new Date().toISOString().slice(0,7),
amount:0,
notes:''
},

vehicleTypes: ['Cargo Truck', 'Dump Truck', 'Utility Truck', 'Tractor Unit', 'Refrigerated Truck', 'Flatbed Truck', 'Tanker Truck'],
vehicleStatuses: ['Active', 'Under Maintenance', 'Out of Service', 'Available'],
workOrderStatuses: ['Pending', 'In Progress', 'Waiting for Parts', 'Completed', 'Cancelled'],

fleet: [
{
id:'TRK-1001',
name:'Volvo FH16',
plate:'ABC-1023',
brand:'Volvo',
type:'Cargo Truck',
mileage:'124,500 km',
status:'Active',
vin:'YV1TS592X61412345',
fuelType:'Diesel',
driver:'Juan Dela Cruz',
registrationExpiry:'2026-08-15',
insuranceStatus:'Valid'
},
{
id:'TRK-1002',
name:'Isuzu Dump Pro',
plate:'XYZ-4412',
brand:'Isuzu',
type:'Dump Truck',
mileage:'89,200 km',
status:'Under Maintenance',
vin:'JALE5W168F7300123',
fuelType:'Diesel',
driver:'Pedro Santos',
registrationExpiry:'2026-06-20',
insuranceStatus:'Valid'
},
{
id:'TRK-1003',
name:'Hino 500 Series',
plate:'DEF-8891',
brand:'Hino',
type:'Cargo Truck',
mileage:'156,800 km',
status:'Active',
vin:'JHDFA16P0AY012345',
fuelType:'Diesel',
driver:'Miguel Reyes',
registrationExpiry:'2026-09-10',
insuranceStatus:'Valid'
},
{
id:'TRK-1004',
name:'Freightliner Cascadia',
plate:'GHI-2234',
brand:'Freightliner',
type:'Tractor Unit',
mileage:'201,400 km',
status:'Available',
vin:'1FUJGLDR53LX12345',
fuelType:'Diesel',
driver:'Unassigned',
registrationExpiry:'2026-07-25',
insuranceStatus:'Pending'
},
{
id:'TRK-1005',
name:'Kenworth T680',
plate:'JKL-5567',
brand:'Kenworth',
type:'Tractor Unit',
mileage:'178,900 km',
status:'Active',
vin:'1XKWD49X3DJ123456',
fuelType:'Diesel',
driver:'Carlos Mendoza',
registrationExpiry:'2026-10-05',
insuranceStatus:'Valid'
},
{
id:'TRK-1006',
name:'Mack Granite',
plate:'MNO-9900',
brand:'Mack Trucks',
type:'Dump Truck',
mileage:'95,300 km',
status:'Out of Service',
vin:'1M2AX09C5FM012345',
fuelType:'Diesel',
driver:'Ramon Garcia',
registrationExpiry:'2025-12-01',
insuranceStatus:'Expired'
},
{
id:'TRK-1007',
name:'Volvo VNL 860',
plate:'PQR-1122',
brand:'Volvo',
type:'Tractor Unit',
mileage:'234,100 km',
status:'Active',
vin:'4V4NC9TH3LN123456',
fuelType:'Diesel',
driver:'Antonio Lim',
registrationExpiry:'2026-11-18',
insuranceStatus:'Valid'
},
{
id:'TRK-1008',
name:'Isuzu Elf NPR',
plate:'STU-3344',
brand:'Isuzu',
type:'Utility Truck',
mileage:'67,500 km',
status:'Active',
vin:'JALFTR16MX7100123',
fuelType:'Diesel',
driver:'Benito Aquino',
registrationExpiry:'2026-04-30',
insuranceStatus:'Valid'
},
{
id:'TRK-1009',
name:'Hino 700 Series',
plate:'VWX-7788',
brand:'Hino',
type:'Refrigerated Truck',
mileage:'112,700 km',
status:'Under Maintenance',
vin:'JHDV1JWPX6S012345',
fuelType:'Diesel',
driver:'Fernando Cruz',
registrationExpiry:'2026-05-22',
insuranceStatus:'Valid'
},
{
id:'TRK-1010',
name:'Freightliner M2',
plate:'YZA-9901',
brand:'Freightliner',
type:'Flatbed Truck',
mileage:'145,600 km',
status:'Active',
vin:'1FVACXDC37HX12345',
fuelType:'Diesel',
driver:'Eduardo Torres',
registrationExpiry:'2026-08-08',
insuranceStatus:'Valid'
}
],

workOrders: [
{
id:'WO-001',
truck:'Volvo FH16',
issue:'Brake Failure - Rear Axle',
description:'Complete brake system failure on rear axle. Brake pads worn beyond acceptable limits. Brake fluid leaking from master cylinder. Requires immediate replacement of brake pads, rotors, and master cylinder rebuild.',
priority:'Emergency',
mechanic:'Michael Reyes',
status:'In Progress',
estimatedCompletion:'2026-05-20',
laborCost: 15000,
partsCost: 28500,
totalCost: 43500
},
{
id:'WO-002',
truck:'Isuzu Dump Pro',
issue:'Engine Overheating',
description:'Engine temperature consistently rising above normal operating range. Radiator may be clogged or thermostat faulty. Coolant level dropping rapidly indicating possible leak in cooling system.',
priority:'High',
mechanic:'Kevin Santos',
status:'Waiting for Parts',
estimatedCompletion:'2026-05-25',
laborCost: 8000,
partsCost: 12000,
totalCost: 20000
},
{
id:'WO-003',
truck:'Hino 500 Series',
issue:'Transmission Slipping',
description:'Automatic transmission experiencing delayed engagement and slipping between gears. Fluid appears burnt and discolored. May require transmission rebuild or replacement of torque converter.',
priority:'High',
mechanic:'Michael Reyes',
status:'In Progress',
estimatedCompletion:'2026-05-22',
laborCost: 20000,
partsCost: 45000,
totalCost: 65000
},
{
id:'WO-004',
truck:'Freightliner Cascadia',
issue:'Air Conditioning Repair',
description:'AC compressor not engaging. Refrigerant pressure readings indicate possible leak in the system. Requires leak detection, refrigerant recharge, and potential compressor replacement.',
priority:'Low',
mechanic:'Kevin Santos',
status:'Pending',
estimatedCompletion:'2026-05-30',
laborCost: 3500,
partsCost: 8500,
totalCost: 12000
},
{
id:'WO-005',
truck:'Kenworth T680',
issue:'Tire Replacement - All Axles',
description:'All tires showing significant tread wear. Front axle tires have visible cord exposure. Recommend replacing all 10 tires for safety compliance and optimal fuel efficiency.',
priority:'Medium',
mechanic:'Michael Reyes',
status:'In Progress',
estimatedCompletion:'2026-05-18',
laborCost: 5000,
partsCost: 95000,
totalCost: 100000
},
{
id:'WO-006',
truck:'Mack Granite',
issue:'Hydraulic System Failure',
description:'Hydraulic pump making excessive noise and failing to maintain pressure. Dump bed not raising properly. Requires hydraulic pump rebuild and filter replacement.',
priority:'High',
mechanic:'Kevin Santos',
status:'Waiting for Parts',
estimatedCompletion:'2026-05-28',
laborCost: 12000,
partsCost: 22000,
totalCost: 34000
},
{
id:'WO-007',
truck:'Volvo VNL 860',
issue:'Oil Change & Filter Service',
description:'Scheduled preventive maintenance. Full synthetic oil change, oil filter replacement, fuel filter replacement, and air filter inspection. Check all fluid levels and top up as needed.',
priority:'Low',
mechanic:'Michael Reyes',
status:'Completed',
estimatedCompletion:'2026-05-15',
laborCost: 2500,
partsCost: 3500,
totalCost: 6000
},
{
id:'WO-008',
truck:'Isuzu Elf NPR',
issue:'Electrical System Diagnosis',
description:'Intermittent electrical issues. Dashboard warning lights flickering. Battery not holding charge properly. Alternator output voltage inconsistent. Requires full electrical system diagnosis.',
priority:'Medium',
mechanic:'Kevin Santos',
status:'In Progress',
estimatedCompletion:'2026-05-21',
laborCost: 4500,
partsCost: 6500,
totalCost: 11000
},
{
id:'WO-009',
truck:'Hino 700 Series',
issue:'Refrigeration Unit Service',
description:'Refrigeration unit not maintaining set temperature. Compressor cycling too frequently. Possible refrigerant leak or thermostat malfunction. Critical for cold chain compliance.',
priority:'High',
mechanic:'Michael Reyes',
status:'In Progress',
estimatedCompletion:'2026-05-19',
laborCost: 10000,
partsCost: 18000,
totalCost: 28000
},
{
id:'WO-010',
truck:'Freightliner M2',
issue:'Annual DOT Inspection',
description:'Comprehensive Department of Transportation annual inspection. Check brakes, lights, tires, suspension, steering, exhaust system, and all safety equipment. Ensure full compliance.',
priority:'Medium',
mechanic:'Kevin Santos',
status:'Pending',
estimatedCompletion:'2026-06-05',
laborCost: 6000,
partsCost: 2000,
totalCost: 8000
}
],

mechanics:[
{
id:'MEC-001',
name:'Michael Reyes',
specialization:'Engine & Transmission',
phone:'+63 912 345 6789',
experience:12,
status:'Busy'
},
{
id:'MEC-002',
name:'Kevin Santos',
specialization:'Electrical & HVAC',
phone:'+63 923 456 7890',
experience:8,
status:'Available'
},
{
id:'MEC-003',
name:'Robert Chen',
specialization:'Brakes & Suspension',
phone:'+63 934 567 8901',
experience:15,
status:'Available'
},
{
id:'MEC-004',
name:'David Park',
specialization:'Hydraulics & Pneumatics',
phone:'+63 945 678 9012',
experience:10,
status:'Off Duty'
}
],

drivers: [
{
id:'DRV-001',
name:'Juan Dela Cruz',
phone:'+63 917 100 2001',
license:'A-2024-117',
status:'Available',
assignedTruck:'Volvo FH16',
route:'Metro Manila - Calamba'
},
{
id:'DRV-002',
name:'Pedro Santos',
phone:'+63 918 110 2202',
license:'A-2024-118',
status:'On Duty',
assignedTruck:'Isuzu Dump Pro',
route:'Cebu - Davao'
},
{
id:'DRV-003',
name:'Miguel Reyes',
phone:'+63 919 120 2303',
license:'A-2024-119',
status:'Available',
assignedTruck:'Hino 500 Series',
route:'North Luzon Loop'
},
{
id:'DRV-004',
name:'Carlos Mendoza',
phone:'+63 920 130 2404',
license:'A-2024-120',
status:'On Duty',
assignedTruck:'Kenworth T680',
route:'Bicol Delivery'
}
],

maintenanceSchedules: [
{
id:'MS-001',
truck:'Volvo FH16',
type:'Oil Change',
dueDate:'2026-05-25',
interval:'3,000 km',
status:'Due Soon',
assignedTo:'Michael Reyes'
},
{
id:'MS-002',
truck:'Hino 500 Series',
type:'Brake Inspection',
dueDate:'2026-05-28',
interval:'2,500 km',
status:'Scheduled',
assignedTo:'Robert Chen'
},
{
id:'MS-003',
truck:'Kenworth T680',
type:'Tire Rotation',
dueDate:'2026-06-01',
interval:'4,000 km',
status:'Upcoming',
assignedTo:'David Park'
}
],

workOrderTimeline: [
{
id:'T-001',
workOrderId:'WO-001',
message:'Work order was created and assigned to Michael Reyes.',
type:'info',
createdAt:'2026-05-12 09:15'
},
{
id:'T-002',
workOrderId:'WO-001',
message:'Brake parts were inspected and the issue was confirmed.',
type:'warning',
createdAt:'2026-05-12 11:00'
},
{
id:'T-003',
workOrderId:'WO-007',
message:'Maintenance completed and the truck has been released.',
type:'success',
createdAt:'2026-05-15 15:40'
}
],

maintenanceHistory: [
{
id:'HIST-001',
truck:'Volvo FH16',
type:'Repair',
date:'2026-03-15',
mechanic:'Michael Reyes',
cost: 25000,
description:'Replaced clutch assembly and pressure plate. Adjusted clutch pedal free play. Test drove for 50km to verify smooth engagement.',
partsReplaced:['Clutch Assembly','Pressure Plate','Release Bearing'],
workOrderId:'WO-015',
mileageAtService:'118,200 km',
nextServiceDue:'128,200 km'
},
{
id:'HIST-002',
truck:'Volvo FH16',
type:'Maintenance',
date:'2026-01-20',
mechanic:'Kevin Santos',
cost: 8000,
description:'Regular preventive maintenance. Changed engine oil, replaced oil filter, checked and topped up coolant, inspected brake pads and rotors.',
partsReplaced:['Engine Oil','Oil Filter','Air Filter'],
workOrderId:'WO-012',
mileageAtService:'115,800 km',
nextServiceDue:'125,800 km'
},
{
id:'HIST-003',
truck:'Isuzu Dump Pro',
type:'Repair',
date:'2026-02-10',
mechanic:'Michael Reyes',
cost: 18000,
description:'Repaired hydraulic lift cylinder seals. Replaced hydraulic fluid and filters. Tested dump bed operation under full load.',
partsReplaced:['Hydraulic Seals','Hydraulic Fluid','Filter Element'],
workOrderId:'WO-014',
mileageAtService:'85,100 km',
nextServiceDue:'95,100 km'
},
{
id:'HIST-004',
truck:'Isuzu Dump Pro',
type:'Oil Change',
date:'2026-04-05',
mechanic:'Kevin Santos',
cost: 4500,
description:'Scheduled oil change service. Used synthetic blend diesel oil. Replaced oil filter and fuel filter. Checked all fluid levels.',
partsReplaced:['Engine Oil','Oil Filter','Fuel Filter'],
workOrderId:'WO-018',
mileageAtService:'88,500 km',
nextServiceDue:'98,500 km'
},
{
id:'HIST-005',
truck:'Hino 500 Series',
type:'Tire Replacement',
date:'2026-03-22',
mechanic:'Robert Chen',
cost: 72000,
description:'Replaced all 6 tires due to tread wear reaching legal limit. Performed wheel alignment and balancing. Adjusted tire pressure to manufacturer specifications.',
partsReplaced:['6x Truck Tires','Wheel Alignment'],
workOrderId:'WO-016',
mileageAtService:'150,300 km',
nextServiceDue:'N/A'
},
{
id:'HIST-006',
truck:'Hino 500 Series',
type:'Inspection',
date:'2026-02-28',
mechanic:'David Park',
cost: 3500,
description:'Quarterly safety inspection. Checked brake system, lighting, tires, suspension components, and emergency equipment. All systems passed inspection.',
partsReplaced:[],
workOrderId:'WO-013',
mileageAtService:'148,900 km',
nextServiceDue:'158,900 km'
},
{
id:'HIST-007',
truck:'Freightliner Cascadia',
type:'Repair',
date:'2026-04-12',
mechanic:'Michael Reyes',
cost: 15000,
description:'Replaced faulty EGR valve and cleaned EGR cooler. Reset engine fault codes. Verified proper EGR flow rates using diagnostic scanner.',
partsReplaced:['EGR Valve','EGR Gasket Set'],
workOrderId:'WO-017',
mileageAtService:'198,200 km',
nextServiceDue:'208,200 km'
},
{
id:'HIST-008',
truck:'Kenworth T680',
type:'Brake Servicing',
date:'2026-03-30',
mechanic:'Robert Chen',
cost: 12000,
description:'Complete brake system service. Replaced front brake pads and rotors. Adjusted rear drum brakes. Flushed and replaced brake fluid.',
partsReplaced:['Brake Pads','Brake Rotors','Brake Fluid'],
workOrderId:'WO-019',
mileageAtService:'175,400 km',
nextServiceDue:'185,400 km'
},
{
id:'HIST-009',
truck:'Mack Granite',
type:'Engine Repair',
date:'2026-01-15',
mechanic:'Michael Reyes',
cost: 85000,
description:'Major engine overhaul. Rebuilt cylinder head, replaced piston rings, honed cylinders, replaced all bearings. Engine compression restored to factory specs.',
partsReplaced:['Piston Rings','Cylinder Head Gasket','Main Bearings','Rod Bearings'],
workOrderId:'WO-011',
mileageAtService:'92,800 km',
nextServiceDue:'102,800 km'
},
{
id:'HIST-010',
truck:'Volvo VNL 860',
type:'Maintenance',
date:'2026-04-20',
mechanic:'Kevin Santos',
cost: 9500,
description:'Comprehensive maintenance service. Changed all fluids, replaced all filters, inspected belts and hoses, lubricated all grease points, checked battery condition.',
partsReplaced:['Engine Oil','Transmission Fluid','Coolant','All Filters'],
workOrderId:'WO-020',
mileageAtService:'230,500 km',
nextServiceDue:'240,500 km'
}
],

inventory: [
{
id:'PART-001',
name:'Brake Pads - Heavy Duty',
sku:'BP-HD-001',
category:'Brakes',
quantity:24,
minStock:10,
unitPrice: 2500,
unit:'set',
location:'Shelf A-12'
},
{
id:'PART-002',
name:'Engine Oil - Synthetic 15W-40',
sku:'EO-SYN-1540',
category:'Fluids',
quantity:45,
minStock:20,
unitPrice: 850,
unit:'gallon',
location:'Shelf B-03'
},
{
id:'PART-003',
name:'Oil Filter - Spin-On',
sku:'OF-SO-003',
category:'Filters',
quantity:18,
minStock:15,
unitPrice: 450,
unit:'pcs',
location:'Shelf A-05'
},
{
id:'PART-004',
name:'Tire - 295/75R22.5',
sku:'TR-29575-225',
category:'Tires',
quantity:8,
minStock:12,
unitPrice: 18500,
unit:'pcs',
location:'Rack C-01'
},
{
id:'PART-005',
name:'Air Filter - Panel',
sku:'AF-PNL-005',
category:'Filters',
quantity:32,
minStock:10,
unitPrice: 1200,
unit:'pcs',
location:'Shelf A-07'
},
{
id:'PART-006',
name:'Brake Fluid - DOT 3',
sku:'BF-DOT3-001',
category:'Fluids',
quantity:12,
minStock:8,
unitPrice: 650,
unit:'gallon',
location:'Shelf B-05'
},
{
id:'PART-007',
name:'Clutch Assembly',
sku:'CL-ASM-007',
category:'Engine',
quantity:5,
minStock:3,
unitPrice: 15000,
unit:'set',
location:'Shelf D-02'
},
{
id:'PART-008',
name:'Radiator - Aluminum',
sku:'RD-AL-008',
category:'Engine',
quantity:3,
minStock:2,
unitPrice: 28000,
unit:'pcs',
location:'Rack D-03'
},
{
id:'PART-009',
name:'Alternator - 24V',
sku:'ALT-24V-009',
category:'Electrical',
quantity:7,
minStock:4,
unitPrice: 8500,
unit:'pcs',
location:'Shelf E-01'
},
{
id:'PART-010',
name:'Hydraulic Pump',
sku:'HP-PMP-010',
category:'Engine',
quantity:2,
minStock:2,
unitPrice: 22000,
unit:'pcs',
location:'Shelf D-04'
}
],

notifications: [
{
id:1,
title:'Overdue Registration',
message:'Mack Granite (MNO-9900) registration expired on Dec 1, 2025.',
type:'danger',
time:'2 hours ago',
read:false
},
{
id:2,
title:'Low Stock Alert',
message:'Tire - 295/75R22.5 is below minimum stock level (8/12).',
type:'warning',
time:'5 hours ago',
read:false
},
{
id:3,
title:'Work Order Completed',
message:'WO-007 for Volvo VNL 860 has been completed.',
type:'info',
time:'1 day ago',
read:true
},
{
id:4,
title:'Insurance Expiring',
message:'Freightliner Cascadia (GHI-2234) insurance status is pending.',
type:'warning',
time:'2 days ago',
read:true
},
{
id:5,
title:'Maintenance Due',
message:'Hino 500 Series (DEF-8891) is due for scheduled maintenance.',
type:'info',
time:'3 days ago',
read:true
}
],

userHistory: [],
driverShifts: [],
technicianIncentives: [],

formData:{

truck:{
name:'',
plate:'',
brand:'',
type:'Cargo Truck',
mileage:'',
status:'Active',
vin:'',
fuelType:'Diesel',
driver:'',
registrationExpiry:'',
insuranceStatus:'Valid'
},

workOrder:{
truck:'',
issue:'',
description:'',
priority:'Medium',
mechanic:'',
status:'Pending',
estimatedCompletion:'',
laborCost:0,
partsCost:0
},

part:{
name:'',
sku:'',
category:'',
quantity:0,
minStock:0,
unitPrice:0,
unit:'pcs',
location:''
},

mechanic:{
name:'',
specialization:'',
phone:'',
experience:0,
status:'Available'
},

driver:{
name:'',
phone:'',
license:'',
status:'Available',
assignedTruck:'',
route:''
},

maintenanceSchedule:{
truck:'',
type:'Oil Change',
dueDate:'',
interval:'',
status:'Scheduled',
assignedTo:''
}

},

get visibleNotifications(){
return this.notifications.filter(notif => !Array.isArray(notif.targetRoles) || notif.targetRoles.includes(this.currentUser.role));
},

get unreadNotifications() {
return this.visibleNotifications.filter(notif => !this.isNotificationRead(notif)).length;
},

can(action){
return Boolean(this.rolePermissions[this.currentUser.role]?.actions.includes(action));
},

canView(view){
if (view === 'users') return this.currentUser.role === 'Admin';
return Boolean(this.rolePermissions[this.currentUser.role]?.views.includes(view));
},

async api(action, payload = {}){
let response;
try{
response = await fetch('api.php', {
method:'POST',
credentials:'same-origin',
headers:{'Content-Type':'application/json'},
body:JSON.stringify({action, ...payload})
});
}catch(error){
throw new Error('Cannot reach the PHP API. Open this site through XAMPP at http://localhost/FleetFixPro/.');
}
let result;
try{
result = await response.json();
}catch(error){
throw new Error('The PHP API returned an invalid response. Check that Apache is running PHP.');
}
if(!response.ok){
const error = new Error(result.error || 'The server request failed.');
error.status = response.status;
throw error;
}
return result;
},

async downloadBackup(){
if(!this.can('export')) return;
try{
const result = await this.api('backup_export');
const content = JSON.stringify(result.backup, null, 2);
const url = URL.createObjectURL(new Blob([content], {type:'application/json'}));
const link = document.createElement('a');
link.href = url;
link.download = 'fleetfix-backup-' + new Date().toISOString().slice(0,10) + '.json';
document.body.appendChild(link);
link.click();
link.remove();
setTimeout(()=>URL.revokeObjectURL(url), 1000);
this.showToast('Application data backup downloaded');
}catch(error){
this.showToast('Backup failed: ' + error.message);
}
},

async selectRestoreBackup(event){
const input = event.target;
const file = input.files && input.files[0];
this.restoreBackupData = null;
if(!file) return;
try{
const backup = JSON.parse(await file.text());
if(!backup || backup.format !== 'fleetfix-backup-v1' || typeof backup.stateJson !== 'string' || typeof backup.sourceStateSha256 !== 'string'){
throw new Error('This is not a supported FleetFix backup file.');
}
const requestSize = new Blob([JSON.stringify({
action:'backup_restore',
backup,
confirmation:'RESTORE FLEETFIX DATA'
})]).size;
if(requestSize > 4900000) throw new Error('Backup file is too large to restore through the application.');
this.restoreBackupData = backup;
this.showToast('Backup file loaded. Review the restore warning before continuing.');
}catch(error){
this.showToast('Could not load backup: ' + error.message);
}finally{
input.value = '';
}
},

async restoreBackup(){
if(!this.can('export') || !this.restoreBackupData || this.restoreConfirmation !== 'RESTORE FLEETFIX DATA') return;
if(!window.confirm('This replaces all shared application records with the selected backup. User accounts will remain unchanged. Continue?')) return;
try{
const result = await this.api('backup_restore', {
backup:this.restoreBackupData,
confirmation:this.restoreConfirmation
});
this.applyState(result.state);
this.stateRevision = result.revision;
this.persistenceConflict = false;
this.restoreBackupData = null;
this.restoreConfirmation = '';
this.updateStats();
this.updateCharts();
this.showToast('Backup restored. User accounts were preserved.');
}catch(error){
this.showToast('Restore failed: ' + error.message);
}
},

applyState(state){
['fleet','workOrders','mechanics','drivers','maintenanceSchedules','workOrderTimeline','maintenanceHistory','inventory','notifications','userHistory','driverShifts','technicianIncentives'].forEach((key)=>{
if(Array.isArray(state[key])) this[key] = state[key];
});
},

acceptLogin(result){
this.currentUser = result.user;
this.isAuthenticated = true;
this.setupRequired = false;
this.stateRevision = result.revision || 0;
this.persistenceConflict = false;
if(result.state) this.applyState(result.state);
else this.saveLocal();
this.currentView = 'dashboard';
this.loginError = '';
this.loginForm = {name:'', username:'', password:''};
this.updateStats();
this.refreshIcons();
this.startRealtimeSync();
},

playLoginIntro(){
const animationId = ++this.loginAnimationId;
const reduceMotion = typeof window !== 'undefined' &&
window.matchMedia &&
window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if(reduceMotion){
this.loginIntroPlaying = false;
this.loginCardVisible = true;
return;
}
this.loginCardVisible = false;
this.loginIntroPlaying = true;
setTimeout(()=>{
if(animationId === this.loginAnimationId){
this.loginIntroPlaying = false;
this.loginCardVisible = true;
}
}, 2300);
},

async login(){
if(!this.serverReady || this.serverBusy) return;
this.serverBusy = true;
this.loginError = '';
try{
const result = this.setupRequired
? await this.api('setup', this.loginForm)
: await this.api('login', this.loginForm);
this.acceptLogin(result);
}catch(error){
this.loginError = error.message;
}finally{
this.serverBusy = false;
}
},

async logout(){
try{
await this.api('logout');
this.stopRealtimeSync();
this.isAuthenticated = false;
this.currentUser = {id:0, name:'', username:'', role:''};
this.currentView = 'dashboard';
this.closeModal();
this.playLoginIntro();
}catch(error){
this.showToast('Sign out failed: ' + error.message);
}
},

async loadUsers(){
if(this.currentUser.role !== 'Admin') return;
try{
const result = await this.api('list_users');
this.users = result.users;
}catch(error){
this.showToast('Could not load accounts: ' + error.message);
}
},

async createUser(){
try{
await fleetPersistenceQueue;
await this.api('create_user', this.userForm);
await this.loadSharedState();
this.userForm = {name:'', username:'', password:'', role:'Staff'};
await this.loadUsers();
this.showToast('Account created');
}catch(error){
this.showToast('Account creation failed: ' + error.message);
}
},

async deleteUser(account){
if(!confirm('Remove the account for ' + account.name + '?')) return;
try{
await fleetPersistenceQueue;
await this.api('delete_user', {id:account.id});
await this.loadSharedState();
await this.loadUsers();
this.showToast('Account removed');
}catch(error){
this.showToast('Account removal failed: ' + error.message);
}
},

get filteredFleet(){
let result = this.fleet;
if(this.searchQueries.fleet){
const q = this.searchQueries.fleet.toLowerCase();
result = result.filter(t =>
t.name.toLowerCase().includes(q) ||
t.plate.toLowerCase().includes(q) ||
t.vin.toLowerCase().includes(q) ||
t.driver.toLowerCase().includes(q) ||
t.brand.toLowerCase().includes(q)
);
}
if(this.filterStatus){
result = result.filter(t => t.status === this.filterStatus);
}
if(this.filterType){
result = result.filter(t => t.type === this.filterType);
}
return result;
},

get filteredWorkOrders(){
let result = this.workOrders;
if(this.searchQueries.workOrders){
const q = this.searchQueries.workOrders.toLowerCase();
result = result.filter(w =>
w.id.toLowerCase().includes(q) ||
w.truck.toLowerCase().includes(q) ||
w.issue.toLowerCase().includes(q) ||
w.mechanic.toLowerCase().includes(q)
);
}
if(this.filterWOPriority){
result = result.filter(w => w.priority === this.filterWOPriority);
}
if(this.filterWOStatus){
result = result.filter(w => w.status === this.filterWOStatus);
}
if(this.filterWOStartDate){
result = result.filter(w => this.workOrderDate(w) && this.workOrderDate(w) >= this.filterWOStartDate);
}
if(this.filterWOEndDate){
result = result.filter(w => this.workOrderDate(w) && this.workOrderDate(w) <= this.filterWOEndDate);
}
return result;
},

get filteredHistory(){
let result = this.maintenanceHistory;
if(this.searchQueries.history){
const q = this.searchQueries.history.toLowerCase();
result = result.filter(h =>
h.truck.toLowerCase().includes(q) ||
h.mechanic.toLowerCase().includes(q) ||
h.description.toLowerCase().includes(q) ||
h.type.toLowerCase().includes(q)
);
}
if(this.filterHistoryTruck){
result = result.filter(h => h.truck === this.filterHistoryTruck);
}
if(this.filterHistoryType){
result = result.filter(h => h.type === this.filterHistoryType);
}
return result.sort((a,b) => new Date(b.date) - new Date(a.date));
},

get filteredInventory(){
let result = this.inventory;
if(this.searchQueries.inventory){
const q = this.searchQueries.inventory.toLowerCase();
result = result.filter(i =>
i.name.toLowerCase().includes(q) ||
i.sku.toLowerCase().includes(q) ||
i.category.toLowerCase().includes(q)
);
}
if(this.filterStock === 'low'){
result = result.filter(i => i.quantity <= i.minStock && i.quantity > 0);
}
if(this.filterStock === 'out'){
result = result.filter(i => i.quantity === 0);
}
if(this.filterStock === 'good'){
result = result.filter(i => i.quantity > i.minStock);
}
if(this.filterInventoryCategory){
result = result.filter(i => i.category === this.filterInventoryCategory);
}
return result;
},

get inventoryCategories(){
return [...new Set(this.inventory.map(part => part.category).filter(Boolean))].sort();
},

get monthlyReportWorkOrders(){
return this.workOrders.filter(wo => (this.workOrderDate(wo) || '').slice(0,7) === this.reportMonth);
},

get monthlyReportCost(){
return this.monthlyReportWorkOrders
.filter(wo => this.isWorkOrderAccepted(wo))
.reduce((sum, wo) => sum + this.workOrderTotal(wo), 0);
},

get expenseChartSeries(){
const count = this.chartPeriod === '12' ? 12 : 6;
const now = new Date();
const months = Array.from({length:count}, (_, index) => new Date(now.getFullYear(), now.getMonth() - count + index + 1, 1));
const totals = {};
const monthKey = month => month.getFullYear() + '-' + String(month.getMonth() + 1).padStart(2, '0');
months.forEach(month => { totals[monthKey(month)] = 0; });
this.workOrders.forEach(wo => {
const month = (this.workOrderDate(wo) || '').slice(0,7);
if(this.isWorkOrderAccepted(wo) && Object.prototype.hasOwnProperty.call(totals, month)){
totals[month] += this.workOrderTotal(wo);
}
});
return {
labels:months.map(month => month.toLocaleString(undefined, {month:'short'})),
values:months.map(month => totals[monthKey(month)])
};
},

workOrderTotal(workOrder){
const total = Number(workOrder.totalCost);
if(workOrder.totalCost !== undefined && workOrder.totalCost !== null && Number.isFinite(total)) return total;
return Number(workOrder.laborCost || 0) + Number(workOrder.partsCost || 0);
},

get monthlyDriverOvertime(){
const totals = {};
this.driverShifts.filter(shift => String(shift.date).slice(0,7) === this.reportMonth).forEach(shift => {
const name = shift.driverName || 'Unknown driver';
if(!totals[name]) totals[name] = {name, dayHours:0, nightHours:0};
const hours = Number(shift.overtimeHours || 0);
if(shift.shift === 'Night') totals[name].nightHours += hours;
else totals[name].dayHours += hours;
});
return Object.values(totals).sort((a,b) => (b.dayHours + b.nightHours) - (a.dayHours + a.nightHours));
},

get monthlyIncentiveTotal(){
return this.technicianIncentives
.filter(item => item.month === this.reportMonth)
.reduce((sum, item) => sum + Number(item.amount || 0), 0);
},

get monthlyStaffPerformance(){
return this.mechanics.map(mech => {
const orders = this.workOrders.filter(wo => wo.mechanic === mech.name);
const completed = orders.filter(wo => this.isWorkOrderAccepted(wo) && wo.status === 'Completed' && this.workOrderCompletionDate(wo).slice(0,7) === this.reportMonth);
const active = orders.filter(wo => !['Completed','Cancelled'].includes(wo.status) && this.workOrderDate(wo).slice(0,7) === this.reportMonth);
const incentive = this.technicianIncentives.find(item => item.technician === mech.name && item.month === this.reportMonth);
return {
name:mech.name,
completed:completed.length,
active:active.length,
laborCost:completed.reduce((sum, wo) => sum + Number(wo.laborCost || 0), 0),
incentive:Number(incentive ? incentive.amount : 0)
};
});
},

get driversOnDutyToday(){
const today = localDateString();
return this.drivers.reduce((onDuty, driver) => {
const latestShift = this.driverShifts.filter(shift => shift.driverId === driver.id && shift.date === today)
.sort((a,b) => String(b.createdAt).localeCompare(String(a.createdAt)))[0];
if(latestShift ? latestShift.status === 'On Duty' : driver.status === 'On Duty'){
onDuty.push({...driver, shift:latestShift ? latestShift.shift : ''});
}
return onDuty;
}, []);
},

get recentDriverShifts(){
return this.driverShifts.slice().sort((a,b) => String(b.date).localeCompare(String(a.date))).slice(0,20);
},

get recentUserHistory(){
return this.userHistory.slice().sort((a,b) => String(b.createdAt).localeCompare(String(a.createdAt)));
},

get recentWorkOrders(){
return this.workOrders.slice().sort((a,b) => {
const priorityOrder = {'Emergency':0,'High':1,'Medium':2,'Low':3};
return priorityOrder[a.priority] - priorityOrder[b.priority];
}).slice(0,5);
},

get upcomingMaintenance(){
return [
{id:1,truck:'Hino 500 Series',type:'Oil Change',dueDate:'2026-05-25',daysLeft:8},
{id:2,truck:'Volvo FH16',type:'Brake Inspection',dueDate:'2026-05-28',daysLeft:11},
{id:3,truck:'Kenworth T680',type:'Tire Rotation',dueDate:'2026-06-01',daysLeft:15},
{id:4,truck:'Isuzu Elf NPR',type:'Filter Replacement',dueDate:'2026-06-05',daysLeft:19}
];
},

get topMechanics(){
const mechCosts = {};
this.workOrders.filter(wo => this.isWorkOrderAccepted(wo)).forEach(wo => {
if(!mechCosts[wo.mechanic]) mechCosts[wo.mechanic] = 0;
mechCosts[wo.mechanic] += this.workOrderTotal(wo);
});
return Object.entries(mechCosts).map(([name,totalCost]) => ({name,totalCost})).sort((a,b) => b.totalCost - a.totalCost).slice(0,5);
},

get mostRepaired(){
const truckCounts = {};
this.workOrders.forEach(wo => {
if(!truckCounts[wo.truck]) truckCounts[wo.truck] = 0;
truckCounts[wo.truck]++;
});
return Object.entries(truckCounts).map(([name,count]) => ({name,count})).sort((a,b) => b.count - a.count).slice(0,5);
},

get commonIssues(){
const issueCounts = {};
this.workOrders.forEach(wo => {
const key = wo.issue.split(' - ')[0];
if(!issueCounts[key]) issueCounts[key] = 0;
issueCounts[key]++;
});
return Object.entries(issueCounts).map(([name,count]) => ({name,count})).sort((a,b) => b.count - a.count).slice(0,5);
},

getViewLabel(){
return this.menuItems.find(m=>m.id===this.currentView)?.label;
},

formatCurrency(value){
return '₱' + (Number(value) || 0).toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2});
},

workOrderDate(workOrder){
const history = this.maintenanceHistory.find(item => item.workOrderId === workOrder.id);
const timeline = this.workOrderTimeline.filter(item => item.workOrderId === workOrder.id).slice().reverse()[0];
return String(workOrder.createdAt || workOrder.date || (history && history.date) || (timeline && timeline.createdAt) || workOrder.estimatedCompletion || '').slice(0,10);
},

workOrderCompletionDate(workOrder){
const history = this.maintenanceHistory.find(item => item.workOrderId === workOrder.id);
return String(workOrder.completedAt || (history && history.date) || workOrder.createdAt || workOrder.estimatedCompletion || '').slice(0,10);
},

nextSequenceId(prefix, records){
let sequence = records.length + 1;
let id = prefix + String(sequence).padStart(3,'0');
while(records.some(record => record.id === id)){
sequence++;
id = prefix + String(sequence).padStart(3,'0');
}
return id;
},

getVehicleStatusClass(status){
const classes = {
'Active': 'bg-emerald-500/20 text-emerald-500',
'Under Maintenance': 'bg-orange-500/20 text-orange-500',
'Out of Service': 'bg-red-500/20 text-red-500',
'Available': 'bg-blue-500/20 text-blue-500'
};
return classes[status] || 'bg-slate-500/20 text-slate-500';
},

getPriorityClass(priority){
const classes = {
'Emergency': 'bg-red-500/20 text-red-500',
'High': 'bg-orange-500/20 text-orange-500',
'Medium': 'bg-blue-500/20 text-blue-500',
'Low': 'bg-slate-500/20 text-slate-500'
};
return classes[priority] || 'bg-slate-500/20 text-slate-500';
},

getStatusClass(status){
const classes = {
'Pending': 'bg-slate-500/20 text-slate-500',
'In Progress': 'bg-blue-500/20 text-blue-500',
'Waiting for Parts': 'bg-amber-500/20 text-amber-500',
'Completed': 'bg-emerald-500/20 text-emerald-500',
'Cancelled': 'bg-red-500/20 text-red-500'
};
return classes[status] || 'bg-slate-500/20 text-slate-500';
},

getStatusTextClass(status){
const classes = {
'Pending': 'text-slate-500',
'In Progress': 'text-blue-500',
'Waiting for Parts': 'text-amber-500',
'Completed': 'text-emerald-500',
'Cancelled': 'text-red-500'
};
return classes[status] || 'text-slate-500';
},

getApprovalStatus(workOrder){
return workOrder.approvalStatus || 'Approved';
},

isWorkOrderAccepted(workOrder){
return this.getApprovalStatus(workOrder) === 'Approved';
},

getApprovalClass(workOrder){
const classes = {
'Approved':'bg-emerald-500/20 text-emerald-500',
'Rejected':'bg-rose-500/20 text-rose-500',
'Changes Requested':'bg-orange-500/20 text-orange-500',
'Pending':'bg-amber-500/20 text-amber-500'
};
return classes[this.getApprovalStatus(workOrder)] || 'bg-slate-500/20 text-slate-500';
},

getTruckPlate(truckName){
const truck = this.fleet.find(t => t.name === truckName);
return truck ? truck.plate : 'N/A';
},

getTruckVIN(truckName){
const truck = this.fleet.find(t => t.name === truckName);
return truck ? truck.vin : 'N/A';
},

getVehicleHistory(truckId){
const truck = this.fleet.find(t => t.id === truckId);
if(!truck) return [];
return this.maintenanceHistory.filter(h => h.truck === truck.name);
},

getMechanicActiveWO(mechName){
return this.workOrders.filter(w => w.mechanic === mechName && w.status !== 'Completed' && w.status !== 'Cancelled').length;
},

getMechanicCompletedWO(mechName){
return this.workOrders.filter(w => w.mechanic === mechName && w.status === 'Completed').length;
},

showToast(msg){
this.notification.message=msg;
this.notification.show=true;
setTimeout(()=>{this.notification.show=false;},3000);
},

recordUserChange(action, recordType, recordId){
this.userHistory.push({
id:this.nextSequenceId('LOG-', this.userHistory),
userId:Number(this.currentUser.id),
userName:this.currentUser.name,
role:this.currentUser.role,
action,
recordType,
recordId:String(recordId),
createdAt:new Date().toISOString()
});
},

saveLocal(){
if(!this.isAuthenticated || this.persistenceConflict) return;
this.localWriteVersion++;
fleetPersistenceQueue = fleetPersistenceQueue.then(async()=>{
if(this.persistenceConflict) return;
const state = {
fleet:this.fleet,
workOrders:this.workOrders,
mechanics:this.mechanics,
drivers:this.drivers,
maintenanceSchedules:this.maintenanceSchedules,
workOrderTimeline:this.workOrderTimeline,
maintenanceHistory:this.maintenanceHistory,
inventory:this.inventory,
notifications:this.notifications,
userHistory:this.userHistory,
driverShifts:this.driverShifts,
technicianIncentives:this.technicianIncentives
};
const result = await this.api('save_state', {state, expectedRevision:this.stateRevision});
this.stateRevision = result.revision;
if(Array.isArray(result.userHistory)) this.userHistory = result.userHistory;
if(this.currentView === 'dashboard' || this.currentView === 'reports') this.updateCharts();
}).catch((error)=>{
console.error('Database save failed:', error);
if(error.status === 409){
this.persistenceConflict = true;
this.showToast(error.message);
}else{
this.showToast('Database save failed: ' + error.message);
}
});
},

async loadSharedState(){
const result = await this.api('load_state');
this.stateRevision = result.revision || 0;
if(result.state) this.applyState(result.state);
else this.saveLocal();
},

startRealtimeSync(){
this.stopRealtimeSync();
if(!this.isAuthenticated || !['Admin','Owner'].includes(this.currentUser.role)) return;
this.realtimeTimer = setInterval(()=>this.syncSharedState(), 5000);
},

stopRealtimeSync(){
if(this.realtimeTimer !== null){
clearInterval(this.realtimeTimer);
this.realtimeTimer = null;
}
},

async syncSharedState(){
if(!this.isAuthenticated || this.persistenceConflict || this.realtimeSyncing) return;
this.realtimeSyncing = true;
try{
await fleetPersistenceQueue;
const writeVersion = this.localWriteVersion;
const result = await this.api('load_state');
if(writeVersion !== this.localWriteVersion) return;
const revision = Number(result.revision || 0);
if(revision <= this.stateRevision || !result.state){
this.realtimeSyncFailures = 0;
return;
}
const seenNotificationIds = new Set(this.visibleNotifications.map(notif => String(notif.id)));
this.applyState(result.state);
this.stateRevision = revision;
this.updateStats();
if(this.currentView === 'dashboard' || this.currentView === 'reports') this.updateCharts();
this.realtimeSyncFailures = 0;
const arrivals = this.visibleNotifications.filter(notif => !seenNotificationIds.has(String(notif.id)));
if(arrivals.length){
arrivals.sort((a,b) => String(a.createdAt || '').localeCompare(String(b.createdAt || '')));
const latest = arrivals[arrivals.length - 1];
this.showToast(latest.title + ': ' + latest.message);
}
}catch(error){
if(error.status === 401){
this.stopRealtimeSync();
this.isAuthenticated = false;
this.currentUser = {id:0, name:'', username:'', role:''};
this.playLoginIntro();
this.showToast('Your session expired. Please sign in again.');
}else{
this.realtimeSyncFailures++;
if(this.realtimeSyncFailures === 1) console.error('Realtime sync failed:', error);
if(this.realtimeSyncFailures === 3) this.showToast('Live notifications are temporarily unavailable.');
}
}finally{
this.realtimeSyncing = false;
}
},

updateStats(){
const totalFleet = this.fleet.length;
const totalWO = this.workOrders.length;
const underRepair = this.workOrders.filter(w => w.status === 'In Progress' || w.status === 'Waiting for Parts').length;
const monthlyExpenses = this.workOrders
.filter(workOrder => this.isWorkOrderAccepted(workOrder))
.reduce((sum, workOrder) => sum + this.workOrderTotal(workOrder), 0);

this.stats = [
{label:'Total Fleet',value:totalFleet.toString(),icon:'truck',trend:'+2.1%'},
{label:'Work Orders',value:totalWO.toString(),icon:'activity',trend:'+5.3%'},
{label:'Under Repair',value:underRepair.toString(),icon:'wrench',trend:'+1.8%'},
{label:'Monthly Expenses',value:this.formatCurrency(monthlyExpenses),icon:'dollar-sign',trend:'+8.2%'}
];

// Update badge
const pendingWO = this.workOrders.filter(w => w.status === 'Pending').length;
const woMenu = this.menuItems.find(m => m.id === 'work-orders');
if(woMenu) {
if(pendingWO > 0) woMenu.badge = pendingWO;
else delete woMenu.badge;
}
},

openModal(type,data=null){
const writePermissions = {addTruck:'vehicleWrite',editTruck:'vehicleWrite',addWorkOrder:'workOrderWrite',editWorkOrder:'workOrderWrite',addPart:'inventoryWrite',addMechanic:'mechanicWrite',editMechanic:'mechanicWrite',addDriver:'driverWrite',editDriver:'driverWrite',addMaintenanceSchedule:'maintenanceWrite',editMaintenanceSchedule:'maintenanceWrite'};
if(writePermissions[type] && !this.can(writePermissions[type])){
this.showToast('You do not have permission for this action.');
return;
}
this.modal.show=true;
this.modal.type=type;

if(type==='addTruck'){
this.modal.title='Add Vehicle';
this.formData.truck={name:'',plate:'',brand:'',type:'Cargo Truck',mileage:'',status:'Active',vin:'',fuelType:'Diesel',driver:'',registrationExpiry:'',insuranceStatus:'Valid'};
}

if(type==='editTruck' && data){
this.modal.title='Edit Vehicle';
const truck = this.fleet.find(t => t.id === data.id);
if(truck) this.formData.truck = {...truck};
}

if(type==='addWorkOrder'){
this.modal.title='Create Work Order';
this.formData.workOrder={truck:data?.truck || '',issue:'',description:'',priority:'Medium',mechanic:'',status:'Pending',estimatedCompletion:'',laborCost:0,partsCost:0};
}

if(type==='editWorkOrder' && data){
this.modal.title='Edit Work Order';
const wo = this.workOrders.find(w => w.id === data.id);
if(wo) this.formData.workOrder = {...wo};
}

if(type==='viewWorkOrder' && data){
this.modal.title='Work Order Details';
this.selectedWorkOrder = this.workOrders.find(w => w.id === data);
}

if(type==='viewVehicle' && data){
this.modal.title='Vehicle Details';
this.selectedVehicle = this.fleet.find(t => t.id === data);
}

if(type==='viewHistory' && data){
this.modal.title='Maintenance History';
this.selectedVehicle = this.fleet.find(t => t.id === data);
}

if(type==='addPart'){
this.modal.title='Add Part';
this.formData.part={name:'',sku:'',category:'',quantity:0,minStock:0,unitPrice:0,unit:'pcs',location:''};
}

if(type==='addMechanic'){
this.modal.title='Add Technician';
this.formData.mechanic={name:'',specialization:'',phone:'',experience:0,status:'Available'};
}

if(type==='editMechanic' && data){
this.modal.title='Edit Technician';
const mech = this.mechanics.find(m => m.id === data.id);
if(mech) this.formData.mechanic = {...mech};
}

if(type==='addDriver'){
this.modal.title='Add Driver';
this.formData.driver={name:'',phone:'',license:'',status:'Available',assignedTruck:'',route:''};
}

if(type==='editDriver' && data){
this.modal.title='Edit Driver';
const driver = this.drivers.find(d => d.id === data.id);
if(driver) this.formData.driver = {...driver};
}

if(type==='addMaintenanceSchedule'){
this.modal.title='Add Maintenance Schedule';
this.formData.maintenanceSchedule={truck:'',type:'Oil Change',dueDate:'',interval:'',status:'Scheduled',assignedTo:''};
}

if(type==='editMaintenanceSchedule' && data){
this.modal.title='Edit Maintenance Schedule';
const schedule = this.maintenanceSchedules.find(s => s.id === data.id);
if(schedule) this.formData.maintenanceSchedule = {...schedule};
}

this.refreshIcons();
},

closeModal(){
this.modal.show=false;
this.selectedWorkOrder=null;
this.selectedVehicle=null;
},

saveTruck(){
if(!this.can('vehicleWrite')) return;
if(this.modal.type === 'editTruck'){
const idx = this.fleet.findIndex(t => t.id === this.formData.truck.id);
if(idx >= 0) this.fleet[idx] = {...this.formData.truck};
this.recordUserChange('Updated', 'Vehicle', this.formData.truck.id);
this.showToast('Vehicle Updated');
} else {
const newTruck = {
id:'TRK-'+(1000+this.fleet.length+1),
...this.formData.truck
};
this.fleet.push(newTruck);
this.recordUserChange('Created', 'Vehicle', newTruck.id);
this.showToast('Vehicle Added');
}
this.saveLocal();
this.updateStats();
this.closeModal();
},

deleteTruck(id){
if(!this.can('vehicleWrite')) return;
if(confirm('Delete this vehicle? All associated work orders will remain but truck reference will be lost.')){
this.recordUserChange('Deleted', 'Vehicle', id);
this.fleet=this.fleet.filter(t=>t.id!==id);
this.saveLocal();
this.updateStats();
this.showToast('Vehicle Deleted');
}
},

saveWorkOrder(){
if(!this.can('workOrderWrite')) return;
const totalCost = parseFloat(this.formData.workOrder.laborCost || 0) + parseFloat(this.formData.workOrder.partsCost || 0);
const woData = {...this.formData.workOrder, totalCost};

if(this.modal.type === 'editWorkOrder'){
const idx = this.workOrders.findIndex(w => w.id === this.formData.workOrder.id);
if(idx >= 0){
const previous = this.workOrders[idx];
woData.createdAt = previous.createdAt || woData.createdAt;
woData.completedAt = previous.completedAt || woData.completedAt;
if(this.currentUser.role === 'Staff' && this.getApprovalStatus(previous) === 'Changes Requested'){
woData.approvalStatus = 'Pending';
delete woData.approvedBy;
delete woData.approvedAt;
delete woData.approvalNote;
this.workOrderTimeline.unshift({
id:this.nextSequenceId('T-', this.workOrderTimeline),
workOrderId:previous.id,
message:'Staff resubmitted the work order for approval.',
type:'info',
createdAt:new Date().toISOString()
});
}
if(woData.status === 'Completed' && !woData.completedAt) woData.completedAt = localDateString();
if(woData.status !== 'Completed') delete woData.completedAt;
this.workOrders[idx] = {...woData};
}
this.recordUserChange('Updated', 'Work order', this.formData.workOrder.id);
this.showToast('Work Order Updated');
} else {
const newWO = {
id:this.nextSequenceId('WO-', this.workOrders),
createdAt:localDateString(),
approvalStatus:this.can('approveWorkOrder') ? 'Approved' : 'Pending',
...woData
};
if(newWO.status === 'Completed') newWO.completedAt = localDateString();
this.workOrders.push(newWO);
this.recordUserChange('Created', 'Work order', newWO.id);
if(newWO.approvalStatus === 'Pending'){
this.notifications.push({
id:this.nextSequenceId('NOTIF-', this.notifications),
title:'Work Order Approval Requested',
message:this.currentUser.name + ' requested approval for ' + newWO.id + ' (' + newWO.truck + ').',
type:'info',
time:new Date().toLocaleString(),
createdAt:new Date().toISOString(),
read:false,
readBy:[],
targetRoles:['Admin','Owner'],
workOrderId:newWO.id
});
}

// Add to history if completed
if(newWO.status === 'Completed'){
this.maintenanceHistory.push({
id:'HIST-'+(String(this.maintenanceHistory.length+1).padStart(3,'0')),
truck:newWO.truck,
type:'Repair',
date:new Date().toISOString().split('T')[0],
mechanic:newWO.mechanic,
cost:newWO.totalCost,
description:newWO.description || newWO.issue,
partsReplaced:[],
workOrderId:newWO.id,
mileageAtService:'N/A',
nextServiceDue:'N/A'
});
}
this.showToast(newWO.approvalStatus === 'Pending' ? 'Work Order submitted for approval' : 'Work Order Created');
}
this.saveLocal();
this.updateStats();
this.closeModal();
},

saveDriver(){
if(!this.can('driverWrite')) return;
if(this.modal.type === 'editDriver'){
const idx = this.drivers.findIndex(d => d.id === this.formData.driver.id);
if(idx >= 0) this.drivers[idx] = {...this.formData.driver};
this.recordUserChange('Updated', 'Driver', this.formData.driver.id);
this.showToast('Driver Updated');
} else {
const newDriver = {
id:'DRV-'+(String(this.drivers.length+1).padStart(3,'0')),
...this.formData.driver
};
this.drivers.push(newDriver);
this.recordUserChange('Created', 'Driver', newDriver.id);
this.showToast('Driver Added');
}
this.saveLocal();
this.closeModal();
},

deleteDriver(id){
if(!this.can('driverWrite')) return;
if(confirm('Delete this driver?')){
const driver = this.drivers.find(item => item.id === id);
this.recordUserChange('Deleted', 'Driver', driver ? driver.name : id);
this.drivers=this.drivers.filter(d=>d.id!==id);
this.saveLocal();
this.showToast('Driver Deleted');
}
},

saveMaintenanceSchedule(){
if(!this.can('maintenanceWrite')) return;
if(this.modal.type === 'editMaintenanceSchedule'){
const idx = this.maintenanceSchedules.findIndex(s => s.id === this.formData.maintenanceSchedule.id);
if(idx >= 0) this.maintenanceSchedules[idx] = {...this.formData.maintenanceSchedule};
this.recordUserChange('Updated', 'Maintenance schedule', this.formData.maintenanceSchedule.id);
this.showToast('Schedule Updated');
} else {
const newSchedule = {
id:'MS-'+(String(this.maintenanceSchedules.length+1).padStart(3,'0')),
...this.formData.maintenanceSchedule
};
this.maintenanceSchedules.push(newSchedule);
this.recordUserChange('Created', 'Maintenance schedule', newSchedule.id);
this.showToast('Schedule Added');
}
this.saveLocal();
this.closeModal();
},

deleteMaintenanceSchedule(id){
if(!this.can('maintenanceWrite')) return;
if(confirm('Delete this maintenance schedule?')){
this.recordUserChange('Deleted', 'Maintenance schedule', id);
this.maintenanceSchedules=this.maintenanceSchedules.filter(s=>s.id!==id);
this.saveLocal();
this.showToast('Schedule Deleted');
}
},

addTimelineEntry(workOrderId, message, type='info'){
const entry = {
id:'T-'+(String(this.workOrderTimeline.length+1).padStart(3,'0')),
workOrderId,
message,
type,
createdAt:new Date().toLocaleString()
};
this.workOrderTimeline.unshift(entry);
this.saveLocal();
},

approveWorkOrder(id){
if(!this.can('approveWorkOrder')) return;
const wo = this.workOrders.find(item => item.id === id);
if(wo && this.getApprovalStatus(wo) === 'Pending'){
wo.approvalStatus = 'Approved';
wo.approvedBy = this.currentUser.name;
wo.approvedAt = new Date().toISOString();
delete wo.approvalNote;
this.recordUserChange('Approved', 'Work order', id);
this.workOrderTimeline.unshift({
id:this.nextSequenceId('T-', this.workOrderTimeline),
workOrderId:id,
message:'Work order approved by ' + this.currentUser.name + '.',
type:'success',
createdAt:new Date().toISOString()
});
this.saveLocal();
this.updateStats();
this.showToast('Work Order Approved');
}
},

decideWorkOrder(id, decision){
if(!this.can('approveWorkOrder') || !['Rejected','Changes Requested'].includes(decision)) return;
const wo = this.workOrders.find(item => item.id === id);
if(!wo || this.getApprovalStatus(wo) !== 'Pending') return;
const promptText = decision === 'Rejected'
? 'Why is this work order being rejected?'
: 'What changes are required before approval?';
const note = window.prompt(promptText);
if(note === null) return;
if(!note.trim()){
this.showToast('A reason is required for this approval decision.');
return;
}
wo.approvalStatus = decision;
wo.approvalNote = note.trim();
wo.approvedBy = this.currentUser.name;
wo.approvedAt = new Date().toISOString();
this.recordUserChange(decision === 'Rejected' ? 'Rejected' : 'Returned for changes', 'Work order', id);
this.workOrderTimeline.unshift({
id:this.nextSequenceId('T-', this.workOrderTimeline),
workOrderId:id,
message:(decision === 'Rejected' ? 'Work order rejected: ' : 'Changes requested: ') + note.trim(),
type:decision === 'Rejected' ? 'warning' : 'info',
createdAt:new Date().toISOString()
});
this.saveLocal();
this.updateStats();
this.showToast(decision === 'Rejected' ? 'Work Order Rejected' : 'Changes Requested');
},

deleteWorkOrder(id){
if(!this.can('workOrderDelete')) return;
if(confirm('Delete this work order?')){
this.recordUserChange('Deleted', 'Work order', id);
this.workOrders=this.workOrders.filter(w=>w.id!==id);
this.saveLocal();
this.updateStats();
this.showToast('Work Order Deleted');
}
},

updateWorkOrderStatus(id,status){
if(!this.can('workOrderWrite')) return;
const wo=this.workOrders.find(w=>w.id===id);
if(wo){
const previousStatus = wo.status;
wo.status=status;
if(status === 'Completed' && !wo.completedAt) wo.completedAt = localDateString();
if(status !== 'Completed') delete wo.completedAt;
if(previousStatus !== status) this.recordUserChange('Changed status to ' + status, 'Work order', id);
if(status === 'Completed' && !this.maintenanceHistory.find(h => h.workOrderId === id)){
this.maintenanceHistory.push({
id:'HIST-'+(String(this.maintenanceHistory.length+1).padStart(3,'0')),
truck:wo.truck,
type:'Repair',
date:localDateString(),
mechanic:wo.mechanic,
cost:wo.totalCost,
description:wo.description || wo.issue,
partsReplaced:[],
workOrderId:wo.id,
mileageAtService:'N/A',
nextServiceDue:'N/A'
});
}
this.saveLocal();
this.updateStats();
this.showToast('Status Updated: ' + status);
}
},

viewWorkOrder(id){
this.openModal('viewWorkOrder', id);
},

viewVehicle(id){
this.openModal('viewVehicle', id);
},

viewVehicleHistory(id){
this.openModal('viewHistory', id);
},

printWorkOrder(id){
const wo = this.workOrders.find(w => w.id === id);
if(wo){
this.printWorkOrderData = wo;
setTimeout(() => { window.print(); }, 500);
}
},

savePart(){
if(!this.can('inventoryWrite')) return;
const newPart = {
id:this.nextSequenceId('PART-', this.inventory),
...this.formData.part
};
this.inventory.push(newPart);
this.recordUserChange('Created', 'Inventory part', newPart.sku);
this.saveLocal();
this.showToast('Part Added');
this.closeModal();
},

adjustStock(partId, delta){
if(!this.can('inventoryWrite')) return;
const part = this.inventory.find(p => p.id === partId);
if(part){
part.quantity = Math.max(0, part.quantity + delta);
this.recordUserChange('Adjusted stock by ' + delta, 'Inventory part', part.sku);
this.saveLocal();
this.showToast('Stock Updated: ' + part.name);
}
},

deductInventoryForWorkOrder(workOrder){
if(!workOrder || !Array.isArray(workOrder.partsUsed)) return;
workOrder.partsUsed.forEach((item) => {
const part = this.inventory.find(p => p.name.toLowerCase() === item.name.toLowerCase());
if(part){
part.quantity = Math.max(0, part.quantity - Number(item.quantity || 0));
}
});
this.saveLocal();
},

saveMechanic(){
if(!this.can('mechanicWrite')) return;
if(this.modal.type === 'editMechanic'){
const idx = this.mechanics.findIndex(m => m.id === this.formData.mechanic.id);
if(idx >= 0) this.mechanics[idx] = {...this.formData.mechanic};
this.recordUserChange('Updated', 'Technician', this.formData.mechanic.id);
this.showToast('Technician Updated');
} else {
const newMech = {
id:'MEC-'+(String(this.mechanics.length+1).padStart(3,'0')),
...this.formData.mechanic
};
this.mechanics.push(newMech);
this.recordUserChange('Created', 'Technician', newMech.id);
this.showToast('Technician Added');
}
this.saveLocal();
this.closeModal();
},

deleteMechanic(id){
if(!this.can('mechanicWrite')) return;
if(confirm('Delete this technician?')){
const mechanic = this.mechanics.find(item => item.id === id);
this.recordUserChange('Deleted', 'Technician', mechanic ? mechanic.name : id);
this.mechanics=this.mechanics.filter(m=>m.id!==id);
this.saveLocal();
this.showToast('Technician Deleted');
}
},

markRead(id){
const notif = this.notifications.find(n => n.id === id);
if(notif){
if(Array.isArray(notif.targetRoles)){
const readerId = Number(this.currentUser.id);
const readers = Array.isArray(notif.readBy) ? notif.readBy.map(Number) : [];
if(!readers.includes(readerId)) readers.push(readerId);
notif.readBy = readers;
}else{
notif.read = true;
}
}
this.saveLocal();
},

isNotificationRead(notif){
if(Array.isArray(notif.targetRoles)){
return Array.isArray(notif.readBy) && notif.readBy.map(Number).includes(Number(this.currentUser.id));
}
return Boolean(notif.read);
},

openNotification(notif){
this.markRead(notif.id);
this.showNotifications = false;
if(notif.workOrderId && this.canView('work-orders')){
this.currentView = 'work-orders';
this.$nextTick(()=>this.openModal('viewWorkOrder', notif.workOrderId));
}
},

markAllRead(){
this.visibleNotifications.forEach(notif => {
if(Array.isArray(notif.targetRoles)){
const readerId = Number(this.currentUser.id);
const readers = Array.isArray(notif.readBy) ? notif.readBy.map(Number) : [];
if(!readers.includes(readerId)) readers.push(readerId);
notif.readBy = readers;
}else{
notif.read = true;
}
});
this.saveLocal();
},

exportData(){
if(!this.can('export')) return;
const data={
fleet:this.fleet,
workOrders:this.workOrders,
mechanics:this.mechanics,
drivers:this.drivers,
maintenanceSchedules:this.maintenanceSchedules,
workOrderTimeline:this.workOrderTimeline,
maintenanceHistory:this.maintenanceHistory,
inventory:this.inventory,
notifications:this.notifications,
userHistory:this.userHistory,
driverShifts:this.driverShifts,
technicianIncentives:this.technicianIncentives
};
const blob=new Blob([JSON.stringify(data,null,2)],{type:'application/json'});
const link=document.createElement('a');
link.href=URL.createObjectURL(blob);
link.download='fleetfix-data-' + new Date().toISOString().split('T')[0] + '.json';
link.click();
this.showToast('Data Exported');
},

saveDriverShift(){
if(!this.can('driverWrite')) return;
const driver = this.drivers.find(item => item.id === this.driverShiftForm.driverId);
const overtimeHours = Number(this.driverShiftForm.overtimeHours);
const dateParts = String(this.driverShiftForm.date).match(/^(\d{4})-(\d{2})-(\d{2})$/);
const validDate = dateParts && Number(dateParts[2]) >= 1 && Number(dateParts[2]) <= 12 &&
Number(dateParts[3]) >= 1 && Number(dateParts[3]) <= new Date(Number(dateParts[1]), Number(dateParts[2]), 0).getDate();
if(!driver || !validDate || !Number.isFinite(overtimeHours) || overtimeHours < 0){
this.showToast('Choose a driver and date, and enter valid overtime hours.');
return;
}
const shift = {
id:this.nextSequenceId('SHIFT-', this.driverShifts),
driverId:driver.id,
driverName:driver.name,
date:this.driverShiftForm.date,
shift:this.driverShiftForm.shift,
status:this.driverShiftForm.status,
overtimeHours,
createdAt:new Date().toISOString()
};
this.driverShifts.unshift(shift);
this.recordUserChange('Recorded ' + shift.shift + ' shift (' + overtimeHours + ' overtime hours)', 'Driver shift', shift.id);
this.saveLocal();
this.showToast('Driver shift recorded');
},

saveTechnicianIncentive(){
if(!this.can('export')) return;
const amount = Number(this.incentiveForm.amount);
if(!this.incentiveForm.technician || !/^\d{4}-(0[1-9]|1[0-2])$/.test(this.incentiveForm.month) || !Number.isFinite(amount) || amount < 0){
this.showToast('Choose a technician and month, and enter a valid incentive amount.');
return;
}
const existing = this.technicianIncentives.find(item => item.technician === this.incentiveForm.technician && item.month === this.incentiveForm.month);
if(existing){
existing.amount = amount;
existing.notes = this.incentiveForm.notes.trim();
existing.updatedAt = new Date().toISOString();
existing.updatedBy = this.currentUser.name;
this.recordUserChange('Updated incentive', 'Technician incentive', existing.technician + ' ' + existing.month);
}else{
const incentive = {
id:this.nextSequenceId('INC-', this.technicianIncentives),
technician:this.incentiveForm.technician,
month:this.incentiveForm.month,
amount,
notes:this.incentiveForm.notes.trim(),
updatedAt:new Date().toISOString(),
updatedBy:this.currentUser.name
};
this.technicianIncentives.push(incentive);
this.recordUserChange('Recorded incentive', 'Technician incentive', incentive.technician + ' ' + incentive.month);
}
this.saveLocal();
this.showToast('Technician incentive saved');
},

downloadInventoryTemplate(){
if(typeof XLSX === 'undefined'){
this.showToast('Excel tools are unavailable. Check your internet connection and reload.');
return;
}
try{
const sheet = XLSX.utils.aoa_to_sheet([['Name','SKU','Category','Quantity','Min Stock','Unit Price','Unit','Location'],['Brake Pads','BP-001','Brakes',10,3,1500,'set','Shelf A-1']]);
const workbook = XLSX.utils.book_new();
XLSX.utils.book_append_sheet(workbook, sheet, 'Parts');
XLSX.writeFile(workbook, 'fleetfix-parts-template.xlsx');
}catch(error){
this.showToast('Could not create the Excel template: ' + error.message);
}
},

async importInventoryExcel(event){
const input = event.target;
const file = input.files && input.files[0];
if(!file) return;
if(!this.can('inventoryWrite')){
this.showToast('You do not have permission to import inventory.');
input.value = '';
return;
}
if(typeof XLSX === 'undefined'){
this.showToast('Excel tools are unavailable. Check your internet connection and reload.');
input.value = '';
return;
}
if(!/\.(xlsx|xls)$/i.test(file.name)){
this.showToast('Choose an .xlsx or .xls workbook.');
input.value = '';
return;
}
try{
const workbook = XLSX.read(await file.arrayBuffer(), {type:'array'});
const sheetName = workbook.SheetNames[0];
if(!sheetName) throw new Error('The workbook has no worksheets.');
const rows = XLSX.utils.sheet_to_json(workbook.Sheets[sheetName], {defval:''});
if(rows.length === 0) throw new Error('The worksheet has no part rows.');
const normalize = value => String(value).trim().toLowerCase().replace(/[^a-z0-9]/g, '');
const existingSkus = new Set(this.inventory.map(part => String(part.sku).trim().toLowerCase()));
const fileSkus = new Set();
const imported = [];
let duplicates = 0;
rows.forEach((row, index) => {
const cells = {};
Object.keys(row).forEach(key => { cells[normalize(key)] = row[key]; });
const get = (...keys) => {
for(const key of keys){
if(cells[normalize(key)] !== undefined) return cells[normalize(key)];
}
return '';
};
const name = String(get('Name','Part Name')).trim();
const sku = String(get('SKU','Part Number')).trim();
const category = String(get('Category')).trim();
const quantityValue = get('Quantity');
const minStockValue = get('Min Stock','Minimum Stock');
const unitPriceValue = get('Unit Price','Price');
const quantity = Number(quantityValue);
const minStock = Number(minStockValue);
const unitPrice = Number(unitPriceValue);
if(!name || !sku || !category || String(quantityValue).trim() === '' || !Number.isInteger(quantity) || quantity < 0 || String(minStockValue).trim() === '' || !Number.isInteger(minStock) || minStock < 0 || String(unitPriceValue).trim() === '' || !Number.isFinite(unitPrice) || unitPrice < 0){
throw new Error('Row ' + (index + 2) + ' must include Name, SKU, Category, whole-number Quantity and Min Stock, and a non-negative Unit Price. No rows were imported.');
}
const normalizedSku = sku.toLowerCase();
if(existingSkus.has(normalizedSku) || fileSkus.has(normalizedSku)){
duplicates++;
return;
}
fileSkus.add(normalizedSku);
imported.push({
id:this.nextSequenceId('PART-', [...this.inventory, ...imported]),
name,
sku,
category,
quantity,
minStock,
unitPrice,
unit:String(get('Unit') || 'pcs').trim(),
location:String(get('Location')).trim()
});
});
if(imported.length === 0){
this.showToast(duplicates + ' duplicate SKU row(s) skipped; no new parts to import.');
return;
}
this.inventory.push(...imported);
this.recordUserChange('Imported ' + imported.length + ' parts from Excel', 'Inventory import', file.name);
this.saveLocal();
this.showToast(imported.length + ' parts imported; ' + duplicates + ' duplicate SKU row(s) skipped.');
}catch(error){
this.showToast('Excel import failed: ' + error.message);
}finally{
input.value = '';
}
},

exportMonthlyReport(){
if(!this.can('export')) return;
if(typeof XLSX === 'undefined'){
this.showToast('Excel tools are unavailable. Check your internet connection and reload.');
return;
}
const workOrders = this.monthlyReportWorkOrders.map(wo => ({
Date:this.workOrderDate(wo),
ID:wo.id,
Vehicle:wo.truck,
Issue:wo.issue,
Technician:wo.mechanic,
Priority:wo.priority,
Status:wo.status,
Labor:Number(wo.laborCost || 0),
Parts:Number(wo.partsCost || 0),
QuotedTotal:this.workOrderTotal(wo),
RecognizedExpense:this.isWorkOrderAccepted(wo) ? this.workOrderTotal(wo) : 0,
Approval:this.getApprovalStatus(wo)
}));
const staff = this.monthlyStaffPerformance.map(row => ({
Technician:row.name,
Completed:row.completed,
Active:row.active,
Labor:Number(row.laborCost),
Incentive:Number(row.incentive)
}));
const shifts = this.driverShifts.filter(shift => String(shift.date).slice(0,7) === this.reportMonth).map(shift => ({
Date:shift.date,
Driver:shift.driverName,
Shift:shift.shift,
Status:shift.status,
OvertimeHours:Number(shift.overtimeHours || 0)
}));
const incentives = this.technicianIncentives.filter(item => item.month === this.reportMonth).map(item => ({
Technician:item.technician,
Month:item.month,
Amount:Number(item.amount),
Notes:item.notes || ''
}));
try{
const workbook = XLSX.utils.book_new();
XLSX.utils.book_append_sheet(workbook, XLSX.utils.json_to_sheet(workOrders), 'Work Orders');
XLSX.utils.book_append_sheet(workbook, XLSX.utils.json_to_sheet(staff), 'Staff Performance');
XLSX.utils.book_append_sheet(workbook, XLSX.utils.json_to_sheet(shifts), 'Driver Shifts');
XLSX.utils.book_append_sheet(workbook, XLSX.utils.json_to_sheet(incentives), 'Incentives');
XLSX.writeFile(workbook, 'fleetfix-report-' + this.reportMonth + '.xlsx');
this.recordUserChange('Exported monthly report', 'Report', this.reportMonth);
this.saveLocal();
}catch(error){
this.showToast('Monthly report export failed: ' + error.message);
}
},

printPage(){
window.print();
},

refreshIcons(){
this.$nextTick(()=>{
if(typeof lucide !== 'undefined') lucide.createIcons();
});
},

toggleTheme(){
this.lightMode = !this.lightMode;
localStorage.setItem('lightMode', this.lightMode);
this.$nextTick(() => {
if (typeof Chart !== 'undefined') this.initCharts();
this.refreshIcons();
});
},

toggleSidebar(){
this.sidebarCollapsed = !this.sidebarCollapsed;
localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed ? 'true' : 'false');
this.refreshIcons();
},

updateCharts(){
this.$nextTick(() => {
if (typeof Chart === 'undefined') return;
['expenseChart','fleetChart','costBreakdownChart','priorityChart','vehicleCostChart'].forEach(id => {
const canvas = document.getElementById(id);
const chart = canvas ? Chart.getChart(canvas) : null;
if(chart) chart.destroy();
});
this.chartInstances = {expense:null,fleet:null,costBreakdown:null,priority:null,vehicleCost:null};
this.initCharts();
});
},

initCharts(){
if (typeof Chart === 'undefined') return;
if (this.chartInitializing) return;

this.chartInitializing = true;

try {
const view = this.currentView;
if (view !== 'dashboard' && view !== 'reports') return;

const firstChartId = view === 'dashboard' ? 'expenseChart' : 'costBreakdownChart';
const firstCanvas = document.getElementById(firstChartId);
const existingChart = firstCanvas ? Chart.getChart(firstCanvas) : null;
if (existingChart) {
existingChart.resize();
existingChart.update();
return;
}

const isLight = this.lightMode;
const textColor = isLight ? '#1e293b' : '#94a3b8';
const gridColor = isLight ? 'rgba(0,0,0,0.1)' : 'rgba(255,255,255,0.05)';

if (view === 'dashboard') {
const expenseCanvas = document.getElementById('expenseChart');
if (expenseCanvas) {
const ctx = expenseCanvas.getContext ? expenseCanvas.getContext('2d') : null;
if (ctx) {
const series = this.expenseChartSeries;

this.chartInstances.expense = new Chart(ctx, {
  type: 'line',
  data: {
    labels: series.labels,
    datasets: [{
      data: series.values,
      borderColor: '#3b82f6',
      backgroundColor: 'rgba(59,130,246,.1)',
      fill: true,
      tension: .4,
      pointBackgroundColor: '#3b82f6',
      pointBorderColor: '#fff',
      pointBorderWidth: 2,
      pointRadius: 5
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      x: { ticks: { color: textColor }, grid: { color: gridColor } },
      y: { ticks: { color: textColor, callback: (v) => '₱' + v / 1000000 + 'M' }, grid: { color: gridColor } }
    }
  }
});
}
}

const fleetCanvas = document.getElementById('fleetChart');
if (fleetCanvas) {
const ctx = fleetCanvas.getContext ? fleetCanvas.getContext('2d') : null;
if (ctx) {
const active = this.fleet.filter(t => t.status === 'Active').length;
const maintenance = this.fleet.filter(t => t.status === 'Under Maintenance').length;
const outOfService = this.fleet.filter(t => t.status === 'Out of Service').length;
const available = this.fleet.filter(t => t.status === 'Available').length;

this.chartInstances.fleet = new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: ['Active','Under Maintenance','Out of Service','Available'],
    datasets: [{
      data: [active, maintenance, outOfService, available],
      backgroundColor: ['#10b981','#f59e0b','#ef4444','#3b82f6'],
      borderWidth: 0
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { position: 'bottom', labels: { color: textColor, padding: 20 } }
    }
  }
});
}
}
}

if (view === 'reports') {
const costCanvas = document.getElementById('costBreakdownChart');
if (costCanvas) {
const ctx = costCanvas.getContext ? costCanvas.getContext('2d') : null;
if (ctx) {
const categories = {};
this.monthlyReportWorkOrders.filter(wo => this.isWorkOrderAccepted(wo)).forEach(wo => {
const cat = String(wo.issue || 'Other').split(' - ')[0] || 'Other';
if (!categories[cat]) categories[cat] = 0;
categories[cat] += this.workOrderTotal(wo);
});

this.chartInstances.costBreakdown = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: Object.keys(categories),
    datasets: [{
      data: Object.values(categories),
      backgroundColor: ['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6','#ec4899'],
      borderRadius: 8
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      x: { ticks: { color: textColor }, grid: { display: false } },
      y: { ticks: { color: textColor, callback: (v) => '₱' + v / 1000 + 'K' }, grid: { color: gridColor } }
    }
  }
});
}
}

const priorityCanvas = document.getElementById('priorityChart');
if (priorityCanvas) {
const ctx = priorityCanvas.getContext ? priorityCanvas.getContext('2d') : null;
if (ctx) {
const priorities = {'Emergency':0,'High':0,'Medium':0,'Low':0};
this.monthlyReportWorkOrders.forEach(wo => {
if (priorities[wo.priority] !== undefined) priorities[wo.priority]++;
});

this.chartInstances.priority = new Chart(ctx, {
  type: 'polarArea',
  data: {
    labels: Object.keys(priorities),
    datasets: [{
      data: Object.values(priorities),
      backgroundColor: ['rgba(239,68,68,0.7)','rgba(245,158,11,0.7)','rgba(59,130,246,0.7)','rgba(148,163,184,0.7)'],
      borderWidth: 0
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { position: 'bottom', labels: { color: textColor, padding: 20 } }
    }
  }
});
}
}

const vehicleCanvas = document.getElementById('vehicleCostChart');
if (vehicleCanvas) {
const ctx = vehicleCanvas.getContext ? vehicleCanvas.getContext('2d') : null;
if (ctx) {
const truckCosts = {};
this.monthlyReportWorkOrders.filter(wo => this.isWorkOrderAccepted(wo)).forEach(wo => {
if (!truckCosts[wo.truck]) truckCosts[wo.truck] = 0;
truckCosts[wo.truck] += this.workOrderTotal(wo);
});
const sorted = Object.entries(truckCosts).sort((a, b) => b[1] - a[1]).slice(0,8);

this.chartInstances.vehicleCost = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: sorted.map(([name]) => name.split(' ')[0]),
    datasets: [{
      data: sorted.map(([,cost]) => cost),
      backgroundColor: '#3b82f6',
      borderRadius: 8
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      x: { ticks: { color: textColor }, grid: { display: false } },
      y: { ticks: { color: textColor, callback: (v) => '₱' + v / 1000 + 'K' }, grid: { color: gridColor } }
    }
  }
});
}
}
}
} catch (e) {
console.error('Chart init failed:', e);
} finally {
this.chartInitializing = false;
}
},

async init(){
const savedSidebar = localStorage.getItem('sidebarCollapsed');
if(savedSidebar !== null){
this.sidebarCollapsed = savedSidebar === 'true';
}

// Watch for view changes to refresh charts
this.$watch('currentView',()=>{
this.refreshIcons();
if(this.currentView === 'users') this.loadUsers();
if(this.currentView === 'dashboard' || this.currentView === 'reports'){
this.$nextTick(()=>{
if (typeof Chart !== 'undefined') {
this.initCharts();
this.$nextTick(() => {
['expenseChart','fleetChart','costBreakdownChart','priorityChart','vehicleCostChart'].forEach((id) => {
const canvas = document.getElementById(id);
if (!canvas) return;
const chart = Chart.getChart(canvas);
if (chart) {
chart.resize();
chart.update();
}
});
});
}
});
}
});

try{
const result = await this.api('status');
this.setupRequired = result.setupRequired;
this.serverReady = true;
if(result.user && this.rolePermissions[result.user.role]){
this.currentUser = result.user;
this.isAuthenticated = true;
await this.loadSharedState();
this.startRealtimeSync();
}else{
this.playLoginIntro();
}
}catch(error){
this.serverError = error.message;
console.error('Could not connect to FleetFix:', error);
if(!this.isAuthenticated) this.playLoginIntro();
}
this.updateStats();
this.refreshIcons();
this.$nextTick(()=>{
if(this.isAuthenticated && typeof Chart !== 'undefined') this.initCharts();
});

// Load theme preference
const savedTheme = localStorage.getItem('lightMode');
if(savedTheme !== null){
this.lightMode = savedTheme === 'true';
}
}

}
}
</script>

</body>
</html>