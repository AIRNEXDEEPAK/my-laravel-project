@include('layouts.header')
<div class="content">
    <div class="pb-5">
        <div class="row g-4">

            <!-- LEFT SECTION -->
            <div class="col-12 col-xxl-6">
                <div class="mb-8">
                    <h2 class="mb-2">Ecommerce Dashboard</h2>
                    <h5 class="text-body-tertiary fw-semibold">
                        Here’s what’s going on at your business right now
                    </h5>
                </div>

                <!-- Status Cards -->
                <div class="row align-items-center g-4">
                    <div class="col-12 col-md-auto">
                        <div class="d-flex align-items-center">
                            <span class="fa-stack" style="min-height:46px;min-width:46px;">
                                <i class="fa-solid fa-square fa-stack-2x text-success-light"></i>
                                <i class="fa-solid fa-circle fa-stack-2x text-stats-circle-success"></i>
                                <i class="fa-solid fa-star fa-stack-1x text-success"></i>
                            </span>
                            <div class="ms-3">
                                <h4 class="mb-0">{{ $todayOrders }} orders today</h4>
                                <p class="text-body-secondary fs-9 mb-0">Total all orders: {{ $totalOrders }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-auto">
                        <div class="d-flex align-items-center">
                            <span class="fa-stack" style="min-height:46px;min-width:46px;">
                                <i class="fa-solid fa-square fa-stack-2x text-danger-light"></i>
                                <i class="fa-solid fa-circle fa-stack-2x text-stats-circle-danger"></i>
                                <i class="fa-solid fa-rotate-left fa-stack-1x text-danger"></i>
                            </span>
                            <div class="ms-3">
                                <h4 class="mb-0">{{ $todayReturns }} returns today</h4>
                                <p class="text-body-secondary fs-9 mb-0">Pending returns: {{ $pendingReturns }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="bg-body-secondary mb-6 mt-4">
            </div>

            <!-- RIGHT SECTION -->
            <div class="col-12 col-xxl-6">
                <div class="row g-3">

                    <!-- Total Orders -->
                    <div class="col-12 col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="mb-1">Today’s Orders</h5>
                                        <h6 class="text-body-tertiary">Total: {{ $totalOrders }}</h6>
                                    </div>
                                    <h4>{{ $todayOrders }}</h4>
                                </div>
                                <div class="d-flex justify-content-center px-4 py-6">
                                    <div class="echart-total-orders" style="height:85px;width:115px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Products -->
                    <div class="col-12 col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="mb-1">Total Products</h5>
                                    </div>
                                    <h4>{{ $totalProducts }}</h4>
                                </div>
                                <div class="pb-0 pt-4">
                                    <div class="echarts-total-products" style="height:180px;width:100%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Today Returns -->
                    <div class="col-12 col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="mb-1">Today’s Returns</h5>
                                        <h6 class="text-body-tertiary">Total Pending: {{ $pendingReturns }}</h6>
                                    </div>
                                    <h4>{{ $todayReturns }}</h4>
                                </div>
                                <div class="d-flex justify-content-center px-4 py-6">
                                    <div class="echart-today-returns" style="height:85px;width:115px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Platforms -->
                    <div class="col-12 col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="mb-2">Total Platforms</h5>
                                <h4>{{ $totalPlatforms }}</h4>
                                <div class="pt-3">
                                    <div class="echarts-total-platforms" style="height:180px;width:100%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Today Orders Pie
    let totalOrdersChart = echarts.init(document.querySelector(".echart-total-orders"));
    totalOrdersChart.setOption({
        tooltip: { trigger: 'item' },
        series: [{
            type: 'pie',
            radius: ['50%', '70%'],
            data: [
                { value: {{ $todayOrders }}, name: 'Today' },
                { value: {{ $totalOrders - $todayOrders }}, name: 'Others' }
            ]
        }]
    });

    // Total Products Bar
    let totalProductsChart = echarts.init(document.querySelector(".echarts-total-products"));
    totalProductsChart.setOption({
        xAxis: { type: 'category', data: ['Cat1','Cat2','Cat3','Cat4'] },
        yAxis: { type: 'value' },
        series: [{ data: [30, 45, 25, 50], type: 'bar' }]
    });

    // Today Returns Pie
    let todayReturnsChart = echarts.init(document.querySelector(".echart-today-returns"));
    todayReturnsChart.setOption({
        tooltip: { trigger: 'item' },
        series: [{
            type: 'pie',
            radius: ['50%', '70%'],
            data: [
                { value: {{ $todayReturns }}, name: 'Today' },
                { value: {{ $pendingReturns }}, name: 'Pending' }
            ]
        }]
    });

    // Total Platforms Bar
    let totalPlatformsChart = echarts.init(document.querySelector(".echarts-total-platforms"));
    totalPlatformsChart.setOption({
        xAxis: { type: 'category', data: ['Platform1','Platform2','Platform3'] },
        yAxis: { type: 'value' },
        series: [{ data: [10, 7, 5], type: 'bar' }]
    });

});
</script>

<script src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js"></script>
@include('layouts.footer')
