@extends("backend.layouts.master")

@section("head")

<head>
    <meta charset="utf-8">
    <title>Events List | Veltrix</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description">
    <meta content="Themesbrand" name="author">

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ url('assets/images/favicon.ico') }}">

    <!-- DataTables -->
    <link href="{{ url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}" rel="stylesheet">

    <!-- Bootstrap Css -->
    <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/icons.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/app.min.css') }}" rel="stylesheet">
</head>
@endsection

@section("content")
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <h4 class="mb-3">Bookings List</h4>

            <!-- Event Filter -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <select id="eventFilter" class="form-control">
                        <option value="">All Events</option>
                        @foreach($events as $event)
                        <option value="{{ $event->title }}">{{ $event->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <table id="bookingTable" class="table table-bordered dt-responsive nowrap">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Event</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Tickets</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td>{{ $booking->event->title ?? 'N/A' }}</td>
                        <td>{{ $booking->name }}</td>
                        <td>{{ $booking->email }}</td>
                        <td>{{ $booking->number_of_ticket }}</td>
                        <td>{{ $booking->total_amount }}</td>
                        <td>
                            <span class="badge bg-success">
                                {{ ucfirst($booking->payment_status) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-info">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td>
                            <button
                                class="btn btn-sm btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#viewBooking{{ $booking->id }}">
                                View
                            </button>
                        </td>
                    </tr>

                    <!-- View Modal -->
                    <div class="modal fade" id="viewBooking{{ $booking->id }}">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Booking Details</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <p><strong>Event:</strong> {{ $booking->event->title ?? 'N/A' }}</p>
                                    <p><strong>Name:</strong> {{ $booking->name }}</p>
                                    <p><strong>Email:</strong> {{ $booking->email }}</p>
                                    <p><strong>Phone:</strong> {{ $booking->phone }}</p>
                                    <p><strong>Tickets:</strong> {{ $booking->number_of_ticket }}</p>
                                    <p><strong>Total Amount:</strong> {{ $booking->total_amount }}</p>
                                    <p><strong>Payment Method:</strong> {{ $booking->payment_method }}</p>
                                    <p><strong>Transaction ID:</strong> {{ $booking->transaction_id }}</p>
                                    <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection


@section("scripts")

<script src="{{ url('assets/libs/jquery/jquery.min.js') }}"></script>
<script src="{{ url('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ url('assets/libs/metismenu/metisMenu.min.js') }}"></script>
<script src="{{ url('assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ url('assets/libs/node-waves/waves.min.js') }}"></script>

<script src="{{ url('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ url('assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ url('assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ url('assets/libs/jszip/jszip.min.js') }}"></script>
<script src="{{ url('assets/libs/pdfmake/build/pdfmake.min.js') }}"></script>
<script src="{{ url('assets/libs/pdfmake/build/vfs_fonts.js') }}"></script>
<script src="{{ url('assets/libs/datatables.net-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ url('assets/libs/datatables.net-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ url('assets/libs/datatables.net-buttons/js/buttons.colVis.min.js') }}"></script>
<script src="{{ url('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ url('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script src="{{ url('assets/js/pages/datatables.init.js') }}"></script>
<script src="{{ url('assets/js/app.js') }}"></script>
@endsection