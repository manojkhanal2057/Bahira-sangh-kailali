@extends('setting::layouts.master')


@section('content')
    <div class="content-wrapper">
        <div class="d-flex justify-content-end"> <a href="{{ route('banks.create') }}" class="btn btn-success text-end">
                Create
            </a></div>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Bank Name</th>
                    <th>Branch</th>
                    <th>Account Name</th>
                    <th>Account Number</th>
                    <th>SWIFT Code</th>
                    <th>QR Image</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($banks as $bank)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $bank->bank_name }}</td>
                        <td>{{ $bank->bank_branch }}</td>
                        <td>{{ $bank->account_name }}</td>
                        <td>{{ $bank->account_number }}</td>
                        <td>{{ $bank->swift_code }}</td>

                        <td>
                            <img src="{{ asset('backend/uploads/banks/' . $bank->qr_image) }}" alt="QR Code" width="80"
                                height="80" style="object-fit: cover;">
                        </td>

                        <td>
                            <a href="{{ route('banks.edit', $bank->id) }}" class="btn btn-sm btn-primary">
                                Edit
                            </a>

                            <form action="{{ route('banks.destroy', $bank->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this bank?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            No bank records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
