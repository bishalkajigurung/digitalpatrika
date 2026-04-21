<x-app-layout>
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Edit Advertise</h4>
            <a href="{{ route('admin.advertise.index') }}" class="btn btn-primary">
                Go back
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.advertise.update', $advertise->id) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                @method('patch')

                <div class="my-3">
                    <label for="company_name">Company Name <span class="text-danger">*</span></label>
                    <input type="text" name="company_name" id="company_name" class="form-control"
                        value="{{ old('company_name', $advertise->company_name) }}">
                    @error('company_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="my-3">
                    <label for="title">Ad Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control"
                        value="{{ old('title', $advertise->title) }}">
                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="my-3">
                    <label for="description">Ad description <span class="text-danger">*</span></label>
                    <input type="text" name="description" id="description" class="form-control"
                        value="{{ old('description', $advertise->description) }}">
                    @error('company_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">

                    <div class="my-3 col-6">
                        <label for="contact">Contact <span class="text-danger"> * </span></label>
                        <input type="text" name="contact" id="contact" class="form-control"
                            value="{{ old('contact', $advertise->contact) }}">
                        @error('contact')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="my-3 col-6">
                        <label for="ad_position">Ad Position <span class="text-danger"> * </span></label>
                        <select name="ad_position" id="ad_position" class="form-control">
                            <option value="header"
                                {{ old('ad_position', $advertise->ad_position) == 'header' ? 'selected' : '' }}>Header
                            </option>
                            <option
                                value="home_page"{{ old('ad_position', $advertise->ad_position) == 'home_page' ? 'selected' : '' }}>
                                Home Page
                            </option>
                            <option
                                value="other_page"{{ old('ad_position', $advertise->ad_position) == 'other_page' ? 'selected' : '' }}>
                                Other
                                Page</option>
                        </select>
                        @error('ad_position')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="my-3 col-6">
                        <label for="redirect_url">Redirect Link <span class="text-danger"> * </span></label>
                        <input type="text" name="redirect_url" id="redirect_url" class="form-control"
                            value="{{ old('redirect_url', $advertise->redirect_url) }}">
                        @error('redirect_url')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="my-3 col-6">
                        <label for="expiry_date">Expire Date <span class="text-danger"> * </span></label>
                        <input type="date" name="expiry_date" id="expiry_date" class="form-control"
                            value="{{ old('expiry_date', $advertise->expiry_date) }}">
                        @error('expiry_date')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                <div class="my-3">
                    <label for="image">Upload Image <span class="text-danger"> * </span></label>
                    <input type="file" name="image" id="image" class="form-control"
                        value="{{ old('image') }}">
                    @error('image')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                    @if ($advertise->image)
                        <div class="mt-2">
                            <p>Current Image:</p>
                            <img src="{{ asset($advertise->image) }}" alt="Current Ad"
                                style="max-height: 150px; border: 1px solid #ddd; padding: 5px;">
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-success">Update Record </button>
            </form>
        </div>
    </div>

</x-app-layout>
