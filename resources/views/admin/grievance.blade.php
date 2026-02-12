@extends('admin.master')
@section('title', 'Grievance Details | ')

@section('css')
<link rel="stylesheet" type="text/css" href="{{asset('assets/admin/css/vendors/datatables.css')}}">
@endsection

@section('style')@endsection

@section('breadcrumb-title')
<h3>Grievance Details</h3>
@endsection

@section('breadcrumb-items')
<button type="button" class="btn btn-info btn-lg" style="margin-right: 5px; padding-left: 10px; padding-right: 10px; background-color: #f05f25;" data-bs-toggle="modal" data-bs-target="#myModal">Export</button>
<!-- <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home"></i></a></li> -->
<!-- <li class="breadcrumb-item">Admission Enquiry</li> -->
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="display" id="basic-1">
                            <thead>                        
                                <tr>
                                    <th>Investment Project</th>
                                    <th>Involved Companies</th>
                                    <th>Location</th>
                                    <th>Affected People</th>
                                    <th>Situation Detail</th>
                                    <th>Actions</th>
                                    <th>Resolve Problems</th>
                                    <th>Attachments</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone Number</th>
                                    <th>Company</th>
                                    <th>Address</th>
                                    <th>Country</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($grievance) && count($grievance) > 0)
                                    @foreach ($grievance as $data)
                                        <tr>
                                            <td>{{$data->investment_project ?? "-"}}</td>
                                            <td>{{$data->involved_companies ?? "-"}}</td>
                                            <td>{{$data->location ?? "-"}}</td>
                                            <td>{{$data->affected_people ?? "-"}}</td>
                                            <td>{{$data->situation_detail ?? "-"}}</td>
                                            <td>{{$data->actions ?? "-"}}</td>
                                            <td>{{$data->resolve_problem ?? "-"}}</td>
                                            <td>
                                                @if($data->attachments)
                                                    @foreach(explode(',', $data->attachments) as $file)
                                                        <a href="{{ asset('storage/assets/grievance/' . trim($file)) }}" target="_blank">
                                                            {{ $file }}
                                                        </a><br>
                                                    @endforeach
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{$data->your_details->first()->name ?? "-"}}</td>
                                            <td>{{$data->your_details->first()->email ?? "-"}}</td>
                                            <td>{{$data->your_details->first()->phone_number ?? "-"}}</td>
                                            <td>{{$data->your_details->first()->company ?? "-"}}</td>
                                            <td>{{$data->your_details->first()->address ?? "-"}}</td>
                                            <td>{{$data->your_details->first()->country ?? "-"}}</td>
                                            <td>{{Carbon\Carbon::parse($data->created_at)->format('d M Y')}}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="3">Showing {{$grievance->firstItem()}} - {{$grievance->lastItem()}} of {{$grievance->total()}} Results</td>
                                        <td colspan="8"><div class="pull-right">{{ $grievance->withQueryString()->onEachSide(1)->links('admin.pagination.default') }}</div></td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="11"><p class="h3 txt-danger text-center">No Data Found</p></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Select Range:</h5>
            </div>
            <div class="modal-body">
                <form action="" id="download-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date1">From:</label>
                                <input type="date" id="date1" name="date1" class="form-control" required max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date2">To:</label>
                                <input type="date" id="date2" name="date2" class="form-control" required max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="download-button" class="btn btn-info btn-sm">Download</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="{{asset('assets/admin/js/datatable/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/admin/js/datatable/datatables/datatable.custom.js')}}"></script>
<script>
    $('#download-button').on('click', function() {
    var date1 = $('#date1').val();
    var date2 = $('#date2').val();

    if (!date1 || !date2) {
        alert('Please select both dates.');
        return; 
    }

    $.ajax({
    url: '{{ route("grievance.export") }}',
    type: 'POST',
    data: {
        date1: date1,
        date2: date2,
        _token: '{{ csrf_token() }}'
    },
    xhrFields: {
        responseType: 'blob'
    },
    success: function(response, status, xhr) {
        var contentType = xhr.getResponseHeader('Content-Type');
        var disposition = xhr.getResponseHeader('Content-Disposition');

        if (contentType && disposition && contentType.includes('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')) {
            var blob = new Blob([response], { type: contentType });

            // Create a temporary URL for the Blob object
            var url = window.URL.createObjectURL(blob);

            // Create a temporary anchor element
            var a = document.createElement('a');
            a.href = url;
            a.download = 'grievance.xlsx'; 
            a.style.display = 'none';

            document.body.appendChild(a);
            a.click();

            // Cleanup
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            alert('Download initiated successfully!');
            $('#myModal').modal('hide');
            $('#download-data')[0].reset(); 
        } else {
            console.error('Invalid or unexpected response type.');
        }
    },
    error: function(xhr, status, error) {
        alert("Something Went Wrong");
        console.error(xhr.responseText);
    }

});

});
</script>

<script>
    $(document).ready(function() {
        $('#myModal').on('hidden.bs.modal', function() {
            $('#download-data')[0].reset();
            $('#date2').removeAttr('min');
        });

        $('#date1').on('change', function() {
            var selectedDate = $(this).val();
            $('#date2').attr('min', selectedDate);
        });

    });
</script>
@endsection

@section('pagejsready')
    $('#nav-grievanceMechanism').addClass('active');
@endsection

@section('pagejsinner')
@endsection
