@extends('setting::layouts.master')

@section('content')
  <div class="content-wrapper p-3">
    <form action="{{ route('banks.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row">

        <div class="col-md-6 mb-3">
            <label for="bank_name" class="form-label">Bank Name</label>
            <input
                type="text"
                name="bank_name"
                id="bank_name"
                class="form-control"
                value="{{ old('bank_name') }}"
                placeholder="Enter bank name"
            >
        </div>

        <div class="col-md-6 mb-3">
            <label for="bank_branch" class="form-label">Bank Branch</label>
            <input
                type="text"
                name="bank_branch"
                id="bank_branch"
                class="form-control"
                value="{{ old('bank_branch') }}"
                placeholder="Enter branch"
            >
        </div>

        <div class="col-md-6 mb-3">
            <label for="account_name" class="form-label">Account Name</label>
            <input
                type="text"
                name="account_name"
                id="account_name"
                class="form-control"
                value="{{ old('account_name') }}"
                placeholder="Enter account name"
            >
        </div>

        <div class="col-md-6 mb-3">
            <label for="account_number" class="form-label">Account Number</label>
            <input
                type="text"
                name="account_number"
                id="account_number"
                class="form-control"
                value="{{ old('account_number') }}"
                placeholder="Enter account number"
            >
        </div>

        <div class="col-md-6 mb-3">
            <label for="swift_code" class="form-label">SWIFT Code</label>
            <input
                type="text"
                name="swift_code"
                id="swift_code"
                class="form-control"
                value="{{ old('swift_code') }}"
                placeholder="Enter SWIFT code"
            >
        </div>

        <div class="col-md-6 mb-3">
            <label for="qr_image" class="form-label">QR Image</label>
            <input
                type="file"
                name="qr_image"
                id="qr_image"
                class="form-control"
                accept="image/*"
            >
        </div>

    </div>

    <button type="submit" class="btn btn-success">
        Save Bank
    </button>
</form>
  </div>
@endsection
