@extends('admin.partial.app')
@section('content')

<link rel="stylesheet" href="{{asset('backend/assets/vendor/libs/apex-charts/apex-charts.css')}}" />
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row g-6">

        <div class="col-xl-4">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-7">
                        <div class="card-body text-nowrap">
                            <h5 class="card-title mb-0">Welcome {{Auth::user()->name}}! 🎉

                            </h5>
                            <div class="d-flex align-items-center justify-content-between ">
                                <p class="mb-0">Total Sale This Month&nbsp;</p>


                            </div>
                            <h4 class="text-primary mb-1">₹{{$arrayData['totalsalethismonth']}}</h4>
                            <a href="{{ route('admin.sales.index') }}" class="btn btn-primary">View Sales</a>
                        </div>
                    </div>
                    <div class="col-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{('backend/assets/img/illustrations/card-advance-sale.png')}}" height="140"
                                alt="view sales" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-md-12">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title mb-0">Statistics</h5>

                    <small class="text-body-secondary">

                        <form method="GET" action="{{ url()->current() }}" class="mb-0">
                            <select name="month" id="month" onchange="this.form.submit()"
                                class="btn btn-sm btn-label-primary dropdown-toggle" style=" line-height: 1;">

                                <option value="01" {{ request('month', now()->format('m')) == '01' ? 'selected' : '' }}>
                                    January
                                </option>

                                <option value="02" {{ request('month', now()->format('m')) == '02' ? 'selected' : '' }}>
                                    February
                                </option>

                                <option value="03" {{ request('month', now()->format('m')) == '03' ? 'selected' : '' }}>
                                    March
                                </option>

                                <option value="04" {{ request('month', now()->format('m')) == '04' ? 'selected' : '' }}>
                                    April
                                </option>

                                <option value="05" {{ request('month', now()->format('m')) == '05' ? 'selected' : '' }}>
                                    May
                                </option>

                                <option value="06" {{ request('month', now()->format('m')) == '06' ? 'selected' : '' }}>
                                    June
                                </option>

                                <option value="07" {{ request('month', now()->format('m')) == '07' ? 'selected' : '' }}>
                                    July
                                </option>

                                <option value="08" {{ request('month', now()->format('m')) == '08' ? 'selected' : '' }}>
                                    August
                                </option>

                                <option value="09" {{ request('month', now()->format('m')) == '09' ? 'selected' : '' }}>
                                    September
                                </option>

                                <option value="10" {{ request('month', now()->format('m')) == '10' ? 'selected' : '' }}>
                                    October
                                </option>

                                <option value="11" {{ request('month', now()->format('m')) == '11' ? 'selected' : '' }}>
                                    November
                                </option>

                                <option value="12" {{ request('month', now()->format('m')) == '12' ? 'selected' : '' }}>
                                    December
                                </option>

                            </select>
                        </form>
                    </small>
                </div>
                <div class="card-body d-flex align-items-end">
                    <div class="w-100">
                        <div class="row gy-3">
                            <div class="col-md-3 col-6">
                                <a href="{{url('admin/orders')}}">
                                    <div class="d-flex align-items-center">
                                        <div class="badge rounded bg-label-primary me-4 p-2">
                                            <i class="icon-base ti tabler-chart-pie-2 icon-lg"></i>
                                        </div>
                                        <div class="card-info">
                                            <h5 class="mb-0">{{$arrayData['totalOrders']}}</h5>
                                            <small>Orders</small>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="{{url('admin/users')}}">
                                    <div class="d-flex align-items-center">
                                        <div class="badge rounded bg-label-info me-4 p-2">
                                            <i class="icon-base ti tabler-users icon-lg"></i>
                                        </div>
                                        <div class="card-info">
                                            <h5 class="mb-0">{{$arrayData['totalUsers']}}</h5>
                                            <small>Customers</small>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="{{url('admin/products')}}">
                                    <div class="d-flex align-items-center">
                                        <div class="badge rounded bg-label-danger me-4 p-2">
                                            <i class="icon-base ti tabler-shopping-cart icon-lg"></i>
                                        </div>
                                        <div class="card-info">
                                            <h5 class="mb-0">{{$arrayData['totalProduct']}}</h5>
                                            <small>Products</small>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center">
                                    <div class="badge rounded bg-label-success me-4 p-2">
                                        <i class="icon-base ti tabler-currency-dollar icon-lg"></i>
                                    </div>
                                    <div class="card-info">
                                        <h5 class="mb-0">₹{{$arrayData['totalSale']}}</h5>
                                        <small>Revenue</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


                <!-- Earning Reports -->
                <div class="col-md-6">
                  <div class="card h-100">
                    <div class="card-header pb-0 d-flex justify-content-between">
                      <div class="card-title mb-0">
                        <h5 class="mb-1">Earning Reports</h5>
                        <p class="card-subtitle">Weekly Earnings Overview</p>
                      </div>
                      <div class="dropdown">
                        <button
                          class="btn btn-text-secondary rounded-pill text-body-secondary border-0 p-2 me-n1"
                          type="button"
                          id="earningReportsId"
                          data-bs-toggle="dropdown"
                          aria-haspopup="true"
                          aria-expanded="false">
                          <i class="icon-base ti tabler-dots-vertical icon-md text-body-secondary"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="earningReportsId">
                          <a class="dropdown-item" href="javascript:void(0);">View More</a>
                          <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                        </div>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row align-items-center g-md-8">
                        <div class="col-12 col-md-5 d-flex flex-column">
                          <div class="d-flex gap-2 align-items-center mb-3 flex-wrap">
                            <h2 class="mb-0">₹468</h2>
                            <div class="badge rounded bg-label-success">+4.2%</div>
                          </div>
                          <small class="text-body">You informed of this week compared to last week</small>
                        </div>
                        <div class="col-12 col-md-7 ps-xl-8">
                          <div id="weeklyEarningReports"></div>
                        </div>
                      </div>
                      <div class="border rounded p-5 mt-5">
                        <div class="row gap-4 gap-sm-0">
                          <div class="col-12 col-sm-4">
                            <div class="d-flex gap-2 align-items-center">
                              <div class="badge rounded bg-label-primary p-1">
                                <i class="icon-base ti tabler-currency-dollar icon-18px"></i>
                              </div>
                              <h6 class="mb-0 fw-normal">Earnings</h6>
                            </div>
                            <h4 class="my-2">₹545.69</h4>
                            <div class="progress w-75" style="height: 4px">
                              <div
                                class="progress-bar"
                                role="progressbar"
                                style="width: 65%"
                                aria-valuenow="65"
                                aria-valuemin="0"
                                aria-valuemax="100"></div>
                            </div>
                          </div>
                          <div class="col-12 col-sm-4">
                            <div class="d-flex gap-2 align-items-center">
                              <div class="badge rounded bg-label-info p-1">
                                <i class="icon-base ti tabler-chart-pie-2 icon-18px"></i>
                              </div>
                              <h6 class="mb-0 fw-normal">Profit</h6>
                            </div>
                            <h4 class="my-2">₹256.34</h4>
                            <div class="progress w-75" style="height: 4px">
                              <div
                                class="progress-bar bg-info"
                                role="progressbar"
                                style="width: 50%"
                                aria-valuenow="50"
                                aria-valuemin="0"
                                aria-valuemax="100"></div>
                            </div>
                          </div>
                          <div class="col-12 col-sm-4">
                            <div class="d-flex gap-2 align-items-center">
                              <div class="badge rounded bg-label-danger p-1">
                                <i class="icon-base ti tabler-brand-paypal icon-18px"></i>
                              </div>
                              <h6 class="mb-0 fw-normal">Expense</h6>
                            </div>
                            <h4 class="my-2">₹74.19</h4>
                            <div class="progress w-75" style="height: 4px">
                              <div
                                class="progress-bar bg-danger"
                                role="progressbar"
                                style="width: 65%"
                                aria-valuenow="65"
                                aria-valuemin="0"
                                aria-valuemax="100"></div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!--/ Earning Reports -->

                <!-- Support Tracker -->
                <div class="col-12 col-md-6">
                  <div class="card h-100">
                    <div class="card-header d-flex justify-content-between">
                      <div class="card-title mb-0">
                        <h5 class="mb-1">Support Tracker</h5>
                        <p class="card-subtitle">Last 7 Days</p>
                      </div>
                      <div class="dropdown">
                        <button
                          class="btn btn-text-secondary rounded-pill text-body-secondary border-0 p-2 me-n1"
                          type="button"
                          id="supportTrackerMenu"
                          data-bs-toggle="dropdown"
                          aria-haspopup="true"
                          aria-expanded="false">
                          <i class="icon-base ti tabler-dots-vertical icon-md text-body-secondary"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="supportTrackerMenu">
                          <a class="dropdown-item" href="javascript:void(0);">View More</a>
                          <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                        </div>
                      </div>
                    </div>
                    <div class="card-body row">
                      <div class="col-12 col-sm-4">
                        <div class="mt-lg-4 mt-lg-2 mb-lg-6 mb-2">
                          <h2 class="mb-0">164</h2>
                          <p class="mb-0">Total Tickets</p>
                        </div>
                        <ul class="p-0 m-0">
                          <li class="d-flex gap-4 align-items-center mb-lg-3 pb-1">
                            <div class="badge rounded bg-label-primary p-1_5">
                              <i class="icon-base ti tabler-ticket icon-md"></i>
                            </div>
                            <div>
                              <h6 class="mb-0 text-nowrap">New Tickets</h6>
                              <small class="text-body-secondary">142</small>
                            </div>
                          </li>
                          <li class="d-flex gap-4 align-items-center mb-lg-3 pb-1">
                            <div class="badge rounded bg-label-info p-1_5">
                              <i class="icon-base ti tabler-circle-check icon-md"></i>
                            </div>
                            <div>
                              <h6 class="mb-0 text-nowrap">Open Tickets</h6>
                              <small class="text-body-secondary">28</small>
                            </div>
                          </li>
                          <li class="d-flex gap-4 align-items-center pb-1">
                            <div class="badge rounded bg-label-warning p-1_5">
                              <i class="icon-base ti tabler-clock icon-md"></i>
                            </div>
                            <div>
                              <h6 class="mb-0 text-nowrap">Response Time</h6>
                              <small class="text-body-secondary">1 Day</small>
                            </div>
                          </li>
                        </ul>
                      </div>
                      <div class="col-12 col-md-8">
                        <div id="supportTracker"></div>
                      </div>
                    </div>
                  </div>
                </div>
                <!--/ Support Tracker -->

        <!-- Website Analytics -->
        <div class="col-xxl-4 col-12">
            <div class="row g-6">
                <!-- Profit last month -->
                <div class="col-xl-6 col-sm-6">
                    <div class="card h-100">
                        <div class="card-header pb-0">
                            <h5 class="card-title mb-1">Profit</h5>
                            <p class="card-subtitle">Last Month</p>
                        </div>
                        <div class="card-body">
                            <div id="profitLastMonth"></div>
                            <div class="d-flex justify-content-between align-items-center mt-3 gap-3">
                                <h4 class="mb-0">624k</h4>
                                <small class="text-success">+8.24%</small>
                            </div>
                        </div>
                    </div>
                </div>
                <!--/ Profit last month -->

                <!-- Expenses -->
                <div class="col-xl-6 col-sm-6">
                    <div class="card h-100">
                        <div class="card-header pb-2">
                            <h5 class="card-title mb-1">{{ $arrayData['AdvanceReceived'] }}</h5>
                            <p class="card-subtitle">Total Advances</p>
                        </div>
                        <div class="card-body">
                            <div id="expensesChart"></div>
                            <div class="mt-3 text-center">
                                <small class="text-body-secondary mt-3">{{ $AdvanceReceivedthismonth}} Advance this
                                    month</small>
                            </div>
                        </div>
                    </div>
                </div>
                <!--/ Expenses -->

                <!-- Generated Leads -->
                <div class="col-xl-12">
                    <div class="card h-100">
                        <div class="card-body d-flex justify-content-between">
                            <div class="d-flex flex-column">
                                <div class="card-title mb-auto">
                                    <h5 class="mb-0 text-nowrap">Generated Leads</h5>
                                    <p class="mb-0">Monthly Report</p>
                                </div>
                                <div class="chart-statistics">
                                    <h3 class="card-title mb-0">{{ $analyticsReport['activeUsers'] }}</h3>
                                    <p class="text-success text-nowrap mb-0">
                                        <i class="icon-base ti tabler-chevron-up me-1"></i> 15.8%
                                    </p>
                                </div>
                            </div>
                            <div id="generatedLeadsChart"></div>
                        </div>
                    </div>
                </div>
                <!--/ Generated Leads -->
            </div>
        </div>
        <div class="col-xl-8 col">
            <div class="swiper-container swiper-container-horizontal swiper swiper-card-advance-bg"
                id="swiper-with-pagination-cards">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="row">
                            <h3>Website Analytics (Last 7 Days)</h3>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Active Users</th>
                                        <th>Page Views</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($report as $row)
                                    @php
                                    $date = \Carbon\Carbon::createFromFormat(
                                    'Ymd',
                                    $row->getDimensionValues()[0]->getValue()
                                    )->format('d F Y');
                                    @endphp
                                    <tr>
                                        <td>{{ $date }}</td>
                                        <td>{{ $row->getMetricValues()[0]->getValue() }}</td>
                                        <td>{{ $row->getMetricValues()[1]->getValue() }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
        <!--/ Website Analytics -->


        <div class="col-xxl-4 col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <div class="card-title mb-0">
                        <h5 class="mb-1">Latest Website Orders</h5>
                        <p class="card-subtitle">Earnings Overview</p>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-text-secondary rounded-pill text-body-secondary border-0 p-2 me-n1"
                            type="button" id="earningReports" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <i class="icon-base ti tabler-dots-vertical icon-md text-body-secondary"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="earningReports">
                            <a class="dropdown-item" href="javascript:void(0);">Download</a>
                            <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                            <a class="dropdown-item" href="javascript:void(0);">Share</a>
                        </div>
                    </div>
                </div>
                <div class="card-body pb-0">
                    <ul class="p-0 m-0">
                        @foreach($latestOrders as $order)
                        <li class="d-flex align-items-center mb-5">
                            <div class="me-4">
                                <span class="badge bg-label-primary rounded p-1_5"><i
                                        class="icon-base ti tabler-chart-pie-2 icon-md"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0"><a
                                            href="{{route('admin.orders.show', $order->id)}}">{{$order->order_code}}</a>
                                    </h6>
                                    <small class="text-body">{{$order->user->name ?? 'unknown'}}</small>
                                </div>
                                <div class="user-progress d-flex align-items-center gap-4">
                                    <small>{{$order->total}}</small>
                                    <div class="d-flex align-items-center gap-1">
                                        <small
                                            class="text-body-secondary">{{ $order->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    <div id="reportBarChart"></div>
                </div>
            </div>
        </div>
        <div class="col-xxl-4 col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <div class="card-title mb-0">
                        <h5 class="mb-1">Popular Products</h5>
                        <p class="card-subtitle">Earnings Overview</p>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-text-secondary rounded-pill text-body-secondary border-0 p-2 me-n1"
                            type="button" id="earningReports" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <i class="icon-base ti tabler-dots-vertical icon-md text-body-secondary"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="earningReports">
                            <a class="dropdown-item" href="javascript:void(0);">Download</a>
                            <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                            <a class="dropdown-item" href="javascript:void(0);">Share</a>
                        </div>
                    </div>
                </div>
                <div class="card-body pb-0">
                    <ul class="p-0 m-0">
                        @foreach($cartProducts as $order)
                        @php
                        $product = \App\Models\Product::find($order->product_id);
                        @endphp
                        <li class="d-flex align-items-center mb-5">
                            <div class="me-4">
                                <span class="badge bg-label-primary rounded p-1_5">
                                    <img src="{{ asset('storage/'.$product->featured_image) }}"
                                        alt="{{ $product->name }}" style="    width: 18px;">
                                </span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0"><a
                                            href="{{route('admin.products.show', $order->product_id)}}">{{ Str::limit($product->name ?? 'unknown', 15, '...') }}</a>
                                    </h6>
                                    <small class="text-body">{{$product->price ?? 'unknown'}}</small>
                                </div>
                                <div class="user-progress d-flex align-items-center gap-4">

                                    <div class="d-flex align-items-center gap-1">
                                        <small class="text-body-secondary">Total Carts -
                                            {{ $product->id ?? 'unknown' }}</small>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    <div id="reportBarChart"></div>
                </div>
            </div>
        </div>
        <div class="col-xxl-4 col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <div class="card-title mb-0">
                        <h5 class="mb-1">Latest Website Orders</h5>
                        <p class="card-subtitle">Earnings Overview</p>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-text-secondary rounded-pill text-body-secondary border-0 p-2 me-n1"
                            type="button" id="earningReports" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <i class="icon-base ti tabler-dots-vertical icon-md text-body-secondary"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="earningReports">
                            <a class="dropdown-item" href="javascript:void(0);">Download</a>
                            <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                            <a class="dropdown-item" href="javascript:void(0);">Share</a>
                        </div>
                    </div>
                </div>
                <div class="card-body pb-0">
                    <ul class="p-0 m-0">
                        @foreach($latestOrders as $order)
                        <li class="d-flex align-items-center mb-5">
                            <div class="me-4">
                                <span class="badge bg-label-primary rounded p-1_5"><i
                                        class="icon-base ti tabler-chart-pie-2 icon-md"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0"><a
                                            href="{{route('admin.orders.show', $order->id)}}">{{$order->order_code}}</a>
                                    </h6>
                                    <small class="text-body">{{$order->user->name ?? 'unknown'}}</small>
                                </div>
                                <div class="user-progress d-flex align-items-center gap-4">
                                    <small>{{$order->total}}</small>
                                    <div class="d-flex align-items-center gap-1">
                                        <small
                                            class="text-body-secondary">{{ $order->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    <div id="reportBarChart"></div>
                </div>
            </div>
        </div>


        <!-- Average Daily Sales -->
        <div class="col-xl-3 col-sm-6">
            <div class="card h-100">
                <div class="card-header pb-0">
                    <h5 class="mb-3 card-title">Average Daily Sales</h5>
                    <p class="mb-0 text-body">Total Sales This Month</p>
                    <h4 class="mb-0">$28,450</h4>
                </div>
                <div class="card-body px-0">
                    <div id="averageDailySales"></div>
                </div>
            </div>
        </div>
        <!--/ Average Daily Sales -->

        <!-- Sales Overview -->
        <div class="col-xl-3 col-sm-6">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <p class="mb-0 text-body">Sales Overview</p>
                        <p class="card-text fw-medium text-success">+18.2%</p>
                    </div>
                    <h4 class="card-title mb-1">$42.5k</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <div class="d-flex gap-2 align-items-center mb-2">
                                <span class="badge bg-label-info p-1 rounded"><i
                                        class="icon-base ti tabler-shopping-cart icon-sm"></i></span>
                                <p class="mb-0">Order</p>
                            </div>
                            <h5 class="mb-0 pt-1">62.2%</h5>
                            <small class="text-body-secondary">6,440</small>
                        </div>
                        <div class="col-4">
                            <div class="divider divider-vertical">
                                <div class="divider-text">
                                    <span class="badge-divider-bg bg-label-secondary">VS</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="d-flex gap-2 justify-content-end align-items-center mb-2">
                                <p class="mb-0">Visits</p>
                                <span class="badge bg-label-primary p-1 rounded"><i
                                        class="icon-base ti tabler-link icon-sm"></i></span>
                            </div>
                            <h5 class="mb-0 pt-1">25.5%</h5>
                            <small class="text-body-secondary">12,749</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mt-6">
                        <div class="progress w-100" style="height: 10px">
                            <div class="progress-bar bg-info" style="width: 70%" role="progressbar" aria-valuenow="70"
                                aria-valuemin="0" aria-valuemax="100"></div>
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 30%"
                                aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Sales Overview -->


    </div>
</div>
<script src="{{asset('backend/assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="{{asset('backend/assets/vendor/libs/swiper/swiper.js')}}"></script>

<script src="asset('backend/assets/js/app-ecommerce-dashboard.js')}}"></script>

<script src="asset('backend/assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
<script src="asset('backend/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
@endsection
