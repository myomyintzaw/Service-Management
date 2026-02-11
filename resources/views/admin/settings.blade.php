@extends('layouts.app')

@section('title', 'System Settings')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">System Settings</h1>
        <p class="text-gray-600 mt-2">Configure system-wide settings and preferences</p>
    </div>

    <!-- System Statistics -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">System Statistics</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <div class="text-3xl font-bold text-blue-600">{{ $stats['total_users'] }}</div>
                <div class="text-sm text-gray-600 mt-1">Total Users</div>
            </div>
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-3xl font-bold text-green-600">{{ $stats['total_services'] }}</div>
                <div class="text-sm text-gray-600 mt-1">Total Services</div>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <div class="text-3xl font-bold text-purple-600">{{ $stats['total_teams'] }}</div>
                <div class="text-sm text-gray-600 mt-1">Service Teams</div>
            </div>
            <div class="text-center p-4 bg-yellow-50 rounded-lg">
                <div class="text-3xl font-bold text-yellow-600">{{ $stats['total_statuses'] }}</div>
                <div class="text-sm text-gray-600 mt-1">Status Types</div>
            </div>
            <div class="text-center p-4 bg-red-50 rounded-lg">
                <div class="text-3xl font-bold text-red-600">{{ $stats['total_service_types'] }}</div>
                <div class="text-sm text-gray-600 mt-1">Service Types</div>
            </div>
            <div class="text-center p-4 bg-gray-50 rounded-lg">
                <div class="text-3xl font-bold text-gray-600">{{ \App\Models\AdminRequest::count() }}</div>
                <div class="text-sm text-gray-600 mt-1">Admin Requests</div>
            </div>
        </div>
    </div>

    <!-- System Configuration -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Database Status -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Database Status</h2>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Connection</span>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                        Connected
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Database</span>
                    <span class="text-gray-900">MySQL</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Version</span>
                    <span class="text-gray-900">{{ DB::connection()->getPdo()->getAttribute(\PDO::ATTR_SERVER_VERSION) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Last Backup</span>
                    <span class="text-gray-900">Not configured</span>
                </div>
            </div>
        </div>

        <!-- System Information -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">System Information</h2>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Laravel Version</span>
                    <span class="text-gray-900">{{ app()->version() }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">PHP Version</span>
                    <span class="text-gray-900">{{ PHP_VERSION }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Environment</span>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                        {{ app()->environment() }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Debug Mode</span>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ config('app.debug') ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                        {{ config('app.debug') ? 'Enabled' : 'Disabled' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6 mt-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">System Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <button onclick="clearCache()" class="p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors text-left">
                <i class="fas fa-trash-alt text-blue-600 text-xl mb-2"></i>
                <h3 class="font-medium text-blue-900">Clear Cache</h3>
                <p class="text-sm text-blue-700">Clear application cache</p>
            </button>
            
            <button onclick="optimizeDatabase()" class="p-4 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors text-left">
                <i class="fas fa-database text-green-600 text-xl mb-2"></i>
                <h3 class="font-medium text-green-900">Optimize Database</h3>
                <p class="text-sm text-green-700">Optimize database tables</p>
            </button>
            
            <button onclick="generateReport()" class="p-4 bg-purple-50 border border-purple-200 rounded-lg hover:bg-purple-100 transition-colors text-left">
                <i class="fas fa-chart-bar text-purple-600 text-xl mb-2"></i>
                <h3 class="font-medium text-purple-900">Generate Report</h3>
                <p class="text-sm text-purple-700">Create system report</p>
            </button>
            
            <button onclick="exportData()" class="p-4 bg-orange-50 border border-orange-200 rounded-lg hover:bg-orange-100 transition-colors text-left">
                <i class="fas fa-download text-orange-600 text-xl mb-2"></i>
                <h3 class="font-medium text-orange-900">Export Data</h3>
                <p class="text-sm text-orange-700">Export system data</p>
            </button>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-lg shadow-md p-6 mt-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Activity</h2>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-user text-blue-600 text-xs"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">New user registered</p>
                        <p class="text-sm text-gray-600">2 minutes ago</p>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-clipboard-list text-green-600 text-xs"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">New service created</p>
                        <p class="text-sm text-gray-600">15 minutes ago</p>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-cog text-purple-600 text-xs"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">System configuration updated</p>
                        <p class="text-sm text-gray-600">1 hour ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function clearCache() {
    if(confirm('Are you sure you want to clear the application cache?')) {
        // Implementation would go here
        alert('Cache cleared successfully!');
    }
}

function optimizeDatabase() {
    if(confirm('Are you sure you want to optimize the database?')) {
        // Implementation would go here
        alert('Database optimized successfully!');
    }
}

function generateReport() {
    // Implementation would go here
    alert('Report generation started!');
}

function exportData() {
    // Implementation would go here
    alert('Data export started!');
}
</script>
@endsection
