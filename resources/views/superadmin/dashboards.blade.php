@extends('layouts.superadmin')
@section('content')
<style>
/* Dashboard Card Styles */
.card-h5-dashboard {
    font-weight: 600;
    font-size: 60px;
    margin: 0;
    text-align: right;
    color: white;
}

.card-text {
    width: 141px;
    height: 27px;
    color: rgba(255, 255, 255, 1);
    font-size: 18px;
    font-weight: 600;
}

/* Background Gradients for Cards */
.bg-gradient-blue {
    background: linear-gradient(98.86deg, #6BAAFC 0%, #305FEC 100%);
}

.bg-gradient-red {
    background: linear-gradient(98.86deg, #EF5E7A 0%, #D35385 100%);
}

.bg-gradient-purple {
    background: linear-gradient(98.86deg, #D623FE 0%, #A530F2 100%);
}

.bg-gradient-orange {
    background: linear-gradient(98.86deg, #FEA623 0%, #C97900 100%);
}
.bg-gradient-reject {
    background: linear-gradient(98.86deg, #b1001d 0%, #C97900 100%);
}


/* Card Icon (Shadow Background Image) */
.card-icon {
    font-weight: 900;
    font-size: 62px;
    position: absolute;
    left: -3px;
    top: 83px;
    transform: rotate(-30deg);
    color: rgba(255, 255, 255, 0.13);
}

/* Sales Analytics Styles */
.analytics-metrics {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.analytics-card {
    padding: 20px;
    border-radius: 12px;
    flex: 1;
    text-align: center;
    font-size: 18px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    min-width: 200px;
}

.analytics-total { background: #e6f0ff; color: #1a365d; }
.analytics-avg { background: #e6fff0; color: #1a202c; }
.analytics-peak { background: #f0e6ff; color: #44337a; }
.analytics-growth { background: #fffbe6; color: #744210; }

.analytics-controls {
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
}

.analytics-controls .btn-group {
    display: flex;
    gap: 5px;
}

.analytics-controls .btn {
    padding: 8px 16px;
    border: 1px solid #ddd;
    background-color: white;
    cursor: pointer;
    border-radius: 6px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.analytics-controls .btn.active {
    background-color: #3b82f6;
    color: white;
    border-color: #3b82f6;
    font-weight: 600;
}

.analytics-controls .btn:hover:not(.active) {
    background-color: #f8f9fa;
    border-color: #3b82f6;
}

.analytics-chart-container {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    min-height: 450px;
}

.loading-spinner {
    display: none;
    text-align: center;
    padding: 40px;
}

.debug-info {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 15px;
    margin: 20px 0;
    font-family: monospace;
    font-size: 12px;
}
</style>

<body>
<div class="my-4 container-fluid">
    <div class="page-content">
        <!-- Original Dashboard Cards -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-5">
            <div class="col">
                <div class="card radius-10 bg-gradient-orange position-relative">
                    <div class="text-center text-white card-body">
                        <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (4).png') }}">
                        <p class="mb-1 card-text">Total Orders</p>
                        <h5 class="mb-0 card-h5-dashboard">{{ $totalOrders }}</h5>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10 bg-gradient-blue position-relative">
                    <div class="text-center text-white card-body">
                        <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (2).png') }}">
                        <p class="mb-1 card-text">Shipped Orders</p>
                        <h5 class="mb-0 card-h5-dashboard">{{ $shippedCount }}</h5>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10 bg-gradient-purple position-relative">
                    <div class="text-center text-white card-body">
                        <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (3).png') }}">
                        <p class="mb-1 card-text">Approved Orders</p>
                        <h5 class="mb-0 card-h5-dashboard">{{ $approvedCount }}</h5>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10 bg-gradient-red position-relative">
                    <div class="text-center text-white card-body">
                        <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (2).png') }}">
                        <p class="mb-1 card-text">Pending Orders</p>
                        <h5 class="mb-0 card-h5-dashboard">{{ $pendingCount }}</h5>
                    </div>
                </div>
            </div>
              <div class="col">
                <div class="card radius-10 bg-gradient-reject position-relative">
                    <div class="text-center text-white card-body">
                        <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (2).png') }}">
                        <p class="mb-1 card-text">Rejected Orders</p>
                        <h5 class="mb-0 card-h5-dashboard">{{ $rejectedCount }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Sales Analytics Section -->
        @if($salesAnalyticsData && isset($salesAnalyticsData['month']))
        <div class="mt-4 row">
            <div class="col-12">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="mb-4 d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <i class='bx bx-trending-up fs-4 me-2'></i>
                                <h6 class="mb-0">Sales Analytics</h6>
                            </div>
                            <div class="font-22 ms-auto"><i class="bx bx-dots-horizontal-rounded"></i></div>
                        </div>

                        <!-- Analytics Metrics Cards -->
                        <div class="analytics-metrics">
                            <div class="analytics-card analytics-total">
                                <strong>Total Sales</strong><br>
                                <span id="totalSalesMetric">£{{ number_format($salesAnalyticsData['month']['metrics']['totalSales'], 2) }}</span>
                            </div>
                            <div class="analytics-card analytics-avg">
                                <strong>Average Daily</strong><br>
                                <span id="avgDailyMetric">£{{ number_format($salesAnalyticsData['month']['metrics']['averageDaily'], 2) }}</span>
                            </div>
                            <div class="analytics-card analytics-peak">
                                <strong>Peak Sales</strong><br>
                                <span id="peakSalesMetric">£{{ number_format($salesAnalyticsData['month']['metrics']['peakSales'], 2) }}</span>
                            </div>
                            <div class="analytics-card analytics-growth">
                                <strong>Growth</strong><br>
                                <span id="growthMetric">{{ $salesAnalyticsData['month']['metrics']['growth'] >= 0 ? '+' : '' }}{{ number_format($salesAnalyticsData['month']['metrics']['growth'], 2) }}%</span>
                            </div>
                        </div>

                        <!-- Analytics Controls -->
                        <div class="analytics-controls">
                            <div class="btn-group">
                                <button class="btn" onclick="setAnalyticsPeriod('week')" data-period="week">This Week</button>
                                <button class="btn active" onclick="setAnalyticsPeriod('month')" data-period="month">This Month</button>
                                <button class="btn" onclick="setAnalyticsPeriod('3months')" data-period="3months">Last 3 Months</button>
                                <button class="btn" onclick="setAnalyticsPeriod('all')" data-period="all">All Results</button>
                            </div>
                            <div class="btn-group">
                                <button class="btn active" onclick="changeAnalyticsType('line')" data-type="line">Line</button>
                                <button class="btn" onclick="changeAnalyticsType('area')" data-type="area">Area</button>
                                <button class="btn" onclick="changeAnalyticsType('column')" data-type="column">Bar</button>
                            </div>
                        </div>

                        <!-- Loading Spinner -->
                        <div class="loading-spinner" id="analyticsLoading">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading analytics data...</p>
                        </div>

                        <!-- Analytics Chart using ApexCharts -->
                        <div class="analytics-chart-container">
                            <div id="salesAnalyticsChart" style="min-height: 400px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="mt-4 row">
            <div class="col-12">
                <div class="alert alert-warning">
                    <h6>Sales Analytics Data Missing</h6>
                    <p>The sales analytics data is not available. Please check the controller output.</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Original Sales Chart -->
        @if($salesChartData && !empty($salesChartData['months']))
        <div class="mt-4 row d-none">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <i class='bx bx-pound fs-4 me-2'></i>
                                <h6 class="mb-0">Monthly Sales Overview</h6>
                            </div>
                            <div class="font-22 ms-auto"><i class="bx bx-dots-horizontal-rounded"></i></div>
                        </div>
                        <div class="gap-2 my-3 d-flex align-items-center ms-auto font-13">
                            <span class="px-1 border rounded cursor-pointer"><i class="bx bxs-circle me-1" style="color: #3498db"></i>Sales</span>
                            <span class="px-1 border rounded cursor-pointer"><i class="bx bxs-circle me-1" style="color: #e8f4fc"></i>Returning Customers</span>
                        </div>
                        <div id="salesApexChart" style="height: 350px;"></div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Order Status Distribution Chart -->
        <div class="mt-4 row d-none">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <i class='bx bx-pie-chart-alt fs-4 me-2'></i>
                                <h6 class="mb-0">Order Status Distribution</h6>
                            </div>
                            <div class="font-22 ms-auto"><i class="bx bx-dots-horizontal-rounded"></i></div>
                        </div>
                        <div id="orderStatusChart" style="height: 300px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Only ApexCharts CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js"></script>

<script>
// Sales Analytics Data from Backend
const salesAnalyticsData = @json($salesAnalyticsData);
// console.log('Sales Analytics Data:', salesAnalyticsData);

// Global variables
let currentAnalyticsPeriod = 'month';
let currentAnalyticsType = 'line';
let salesAnalyticsChart;

function updateStatus(message) {
    const statusElement = document.getElementById('status-text');
    if (statusElement) {
        statusElement.textContent = message;
    }
}

// Initialize Sales Analytics Chart using ApexCharts
function initializeSalesAnalyticsChart() {
    console.log('Initializing ApexCharts analytics chart...');
    updateStatus('Initializing chart...');

    try {
        if (typeof ApexCharts === 'undefined') {
            throw new Error('ApexCharts library not loaded');
        }

        const data = salesAnalyticsData[currentAnalyticsPeriod];
        if (!data || !data.labels || !data.salesData || !data.orderData) {
            throw new Error('Invalid data structure');
        }

        console.log('Chart data:', {
            labels: data.labels.length,
            sales: data.salesData.length,
            orders: data.orderData.length
        });

        // Destroy existing chart
        if (salesAnalyticsChart) {
            salesAnalyticsChart.destroy();
        }

        const chartElement = document.querySelector("#salesAnalyticsChart");
        if (!chartElement) {
            throw new Error('Chart container not found');
        }

        // Prepare chart configuration
        const options = {
           series: [
        {
            name: 'Sales (£)',
            type: currentAnalyticsType === 'column' ? 'bar' : currentAnalyticsType,
            data: data.salesData.map(val => Number(val).toFixed(2)),
            yAxisIndex: 0
        },
        {
            name: 'Orders',
            type: currentAnalyticsType === 'column' ? 'bar' : 'line',
            data: data.orderData,
            yAxisIndex: 1
        }
    ],
            chart: {
                height: 400,
                type: 'line',
                fontFamily: 'Poppins, sans-serif',
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: false,
                        zoom: false,
                        zoomin: false,
                        zoomout: false,
                        pan: false,
                        reset: false
                    }
                },
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800
                }
            },
            colors: ['#3b82f6', '#10b981'],
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth',
                width: [3, 3]
            },
            fill: {
                type: currentAnalyticsType === 'area' ? 'gradient' : 'solid',
                gradient: {
                    shadeIntensity: 1,
                    inverseColors: false,
                    opacityFrom: 0.45,
                    opacityTo: 0.05,
                    stops: [20, 100, 100, 100]
                }
            },
            grid: {
                borderColor: '#f1f1f1',
                strokeDashArray: 3
            },
            markers: {
                size: 4,
                colors: ['#3b82f6', '#10b981'],
                strokeColors: '#fff',
                strokeWidth: 2,
                hover: {
                    size: 6
                }
            },
            xaxis: {
                categories: data.labels,
                labels: {
                    style: {
                        colors: '#777',
                        fontSize: '12px'
                    }
                },
                axisBorder: {
                    show: true,
                    color: '#e0e0e0'
                },
                axisTicks: {
                    show: true,
                    color: '#e0e0e0'
                }
            },
            yaxis: [
                {
                    title: {
                        text: 'Sales (£)',
                        style: {
                            color: '#3b82f6',
                            fontSize: '12px',
                            fontWeight: 600
                        }
                    },
                    labels: {
                        formatter: function(value) {
                            return '£' + Number(value).toFixed(0);
                        },
                        style: {
                            colors: '#777',
                            fontSize: '12px'
                        }
                    }
                },
                {
                    opposite: true,
                    title: {
                        text: 'Orders',
                        style: {
                            color: '#10b981',
                            fontSize: '12px',
                            fontWeight: 600
                        }
                    },
                    labels: {
                        formatter: function(value) {
                            return Math.round(value);
                        },
                        style: {
                            colors: '#777',
                            fontSize: '12px'
                        }
                    }
                }
            ],
            tooltip: {
                shared: true,
                intersect: false,
                y: [
                    {
                        formatter: function(val) {
                            return '£' + Number(val).toFixed(2);
                        }
                    },
                    {
                        formatter: function(val) {
                            return val + ' orders';
                        }
                    }
                ]
            },
            legend: {
                position: 'top',
                horizontalAlign: 'center',
                offsetY: -10,
                markers: {
                    width: 10,
                    height: 10,
                    radius: 2
                }
            }
        };

        // Create chart
        salesAnalyticsChart = new ApexCharts(chartElement, options);
        salesAnalyticsChart.render().then(() => {
            console.log('Chart rendered successfully');
            updateStatus('Chart loaded successfully ✓');
            hideAnalyticsLoading();
        }).catch(error => {
            console.error('Chart render error:', error);
            updateStatus('Chart render failed: ' + error.message);
            hideAnalyticsLoading();
        });

    } catch (error) {
        console.error('Error initializing analytics chart:', error);
        updateStatus('Error: ' + error.message);
        hideAnalyticsLoading();
    }
}

function setAnalyticsPeriod(period) {
    console.log('Setting period to:', period);
    updateStatus('Updating period...');

    if (currentAnalyticsPeriod === period) return;

    currentAnalyticsPeriod = period;

    // Update active button
    document.querySelectorAll('[data-period]').forEach(btn => btn.classList.remove('active'));
    const activeButton = document.querySelector(`[data-period="${period}"]`);
    if (activeButton) {
        activeButton.classList.add('active');
    }

    if (!salesAnalyticsData[period]) {
        console.error('No data for period:', period);
        updateStatus('No data for ' + period);
        return;
    }

    showAnalyticsLoading();

    setTimeout(() => {
        updateAnalyticsChart();
        updateMetrics();
    }, 300);
}

function changeAnalyticsType(type) {
    console.log('Changing type to:', type);

    if (currentAnalyticsType === type) return;

    currentAnalyticsType = type;

    // Update active button
    document.querySelectorAll('[data-type]').forEach(btn => btn.classList.remove('active'));
    const activeButton = document.querySelector(`[data-type="${type}"]`);
    if (activeButton) {
        activeButton.classList.add('active');
    }

    showAnalyticsLoading();

    setTimeout(() => {
        updateAnalyticsChart();
    }, 200);
}

function updateAnalyticsChart() {
    console.log('Updating chart...');
    initializeSalesAnalyticsChart();
}

function updateMetrics() {
    console.log('Updating metrics...');

    try {
        const metrics = salesAnalyticsData[currentAnalyticsPeriod].metrics;

        const elements = {
            totalSalesMetric: '£' + Number(metrics.totalSales).toLocaleString('en-GB', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }),
            avgDailyMetric: '£' + Number(metrics.averageDaily).toLocaleString('en-GB', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }),
            peakSalesMetric: '£' + Number(metrics.peakSales).toLocaleString('en-GB', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }),
            growthMetric: (Number(metrics.growth) >= 0 ? '+' : '') + Number(metrics.growth).toFixed(2) + '%'
        };

        for (const [id, value] of Object.entries(elements)) {
            const element = document.getElementById(id);
            if (element) {
                element.textContent = value;
                // Add color coding for growth
                if (id === 'growthMetric') {
                    element.style.color = Number(metrics.growth) >= 0 ? '#10b981' : '#ef4444';
                }
            }
        }

        console.log('Metrics updated successfully');

    } catch (error) {
        console.error('Error updating metrics:', error);
    }
}

function showAnalyticsLoading() {
    const loadingElement = document.getElementById('analyticsLoading');
    const chartContainer = document.querySelector('.analytics-chart-container');

    if (loadingElement) {
        loadingElement.style.display = 'block';
    }
    if (chartContainer) {
        chartContainer.style.opacity = '0.5';
    }
}

function hideAnalyticsLoading() {
    const loadingElement = document.getElementById('analyticsLoading');
    const chartContainer = document.querySelector('.analytics-chart-container');

    if (loadingElement) {
        loadingElement.style.display = 'none';
    }
    if (chartContainer) {
        chartContainer.style.opacity = '1';
    }
}

// Initialize everything when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing...');
    updateStatus('DOM loaded, starting initialization...');

    // Validate data
    if (!salesAnalyticsData || !salesAnalyticsData.month) {
        updateStatus('No analytics data available');
        return;
    }

    // Initialize with delay to ensure DOM is ready
    setTimeout(() => {
        initializeSalesAnalyticsChart();
    }, 500);

    // Initialize other charts
    @if($salesChartData && !empty($salesChartData['months']))
    setTimeout(() => {
        initializeApexCharts();
    }, 1000);
    @endif

    setTimeout(() => {
        initializeOrderStatusChart();
    }, 1500);
});

// ApexCharts for Monthly Sales Overview
@if($salesChartData && !empty($salesChartData['months']))
function initializeApexCharts() {
    console.log('Initializing monthly sales chart...');

    try {
        const months = @json($salesChartData['months']);
        const salesData = @json($salesChartData['salesData']);
        const returningCustomerData = @json($salesChartData['returningCustomerData']);

        const options = {
            series: [
                {
                    name: 'Sales',
                    data: salesData,
                    color: '#3498db'
                },
                {
                    name: 'Returning Customers',
                    data: returningCustomerData,
                    color: '#e8f4fc'
                }
            ],
            chart: {
                height: 350,
                type: 'area',
                fontFamily: 'Poppins, sans-serif',
                toolbar: { show: false }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            xaxis: { categories: months },
            yaxis: {
                labels: {
                    formatter: function(value) {
                        return '£' + value.toFixed(0);
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function(val, { seriesIndex }) {
                        return seriesIndex === 0 ? '£' + val.toFixed(2) : val;
                    }
                }
            }
        };

        const chart = new ApexCharts(document.querySelector("#salesApexChart"), options);
        chart.render();

    } catch (error) {
        console.error('Error initializing monthly sales chart:', error);
    }
}
@endif

// Order Status Chart
function initializeOrderStatusChart() {
    console.log('Initializing order status chart...');

    try {
        const orderStatusData = [
            { status: 'Pending', count: {{ $pendingCount }} },
            { status: 'Approved', count: {{ $approvedCount }} },
            { status: 'Shipped', count: {{ $shippedCount }} },
            { status: 'Delivered', count: {{ $deliveredCount }} }
        ];

        const statusColors = ['#EF5E7A', '#D623FE', '#6BAAFC', '#FEA623'];

        const options = {
            series: orderStatusData.map(item => item.count),
            chart: {
                type: 'donut',
                height: 300
            },
            labels: orderStatusData.map(item => item.status),
            colors: statusColors,
            legend: { position: 'bottom' },
            plotOptions: {
                pie: {
                    donut: {
                        size: '60%'
                    }
                }
            }
        };

        const chart = new ApexCharts(document.querySelector("#orderStatusChart"), options);
        chart.render();

    } catch (error) {
        console.error('Error initializing order status chart:', error);
    }
}
</script>

@endsection
