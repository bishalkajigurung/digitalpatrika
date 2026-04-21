<x-app-layout>
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Advertises</h4>
            <a href="{{ route('admin.advertise.create') }}" class="btn btn-primary">
                Add New
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="table-1">
                    <thead>
                        <tr>
                            <th class="text-center">
                                SN
                            </th>
                            <th>Company Name</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th>Contact</th>
                            <th>Ad Position</th>
                            <th>Expire Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($advertises as $i => $advertise)
                            <tr>
                                <td>
                                    {{ ++$i }}
                                </td>
                                <td>{{ $advertise->company_name }}</td>
                                <td>{{ $advertise->title }}</td>
                                <td>{{ $advertise->description }}</td>
                                <td>
                                    <img src="{{ asset($advertise->image) }}" width="80" alt="">
                                </td>
                                <td>{{ $advertise->contact }}</td>
                                <td>{{ $advertise->ad_position }}</td>
                                <td>{{ $advertise->expiry_date }}</td>
                                <td class="d-flex">
                                    <a href="{{ route('admin.advertise.edit', $advertise->id) }}"
                                        class="btn btn-primary btn-sm">Edit</a>
                                    <form action="{{ route('admin.advertise.destroy', $advertise->id) }}"
                                        method="post">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-app-layout>
