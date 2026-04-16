@extends( 'layouts.layout')
@section('content')
  <div class="container">
    <div class="card">
        <div class="card-header">
          <div class="row">
            <div class="col">
              <h2>Product List</h2>
            </div>
            <div class="col">
              <div class="row">
                <div class="col-md-6">
                <form class="d-flex" role="search" action="{{ route('product.index') }}" method="GET">
                   @csrf
                   <input class="form-control me-2" name="search" type="search" placeholder="Search" aria-label="Search"/>
                   <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
                </div>
                <div class="col-md-6 ">
                  <div class="row">
                    <div class="col">
                      <a href="{{route('product.trashed')}}" class=" float-end btn btn-warning">Show Deleted </a>
                    </div>
                    <div class="col">
                      <a href="{{ route('product.create') }}" class=" float-end btn btn-success">Add New </a>
                    </div>
                  </div>

                </div>

                </div>
              </div>

            </div>
          </div>
          @if(Session::has('success'))
             <span class="alert alert-success p-2">{{ Session::get('success') }}</span>
          @endif
           @if(Session::has('error'))
             <span>{{ Session::get('error') }}</span>
          @endif
        <div class="card-boby">
         <table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Product Name</th>
      <th scope="col">Category</th>
      <th scope ="col">Quantity</th>
      <th scope ="col">Price</th>
      <th scope ="col">Status</th>
      <th scope ="col">Description</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    @if (count($products) > 0)
     @foreach ($products as $product)
    <tr>
      <th scope="row">{{ $loop->iteration }}</th>
      <td>{{ $product->name}}</td>
      <td>{{ $product->category->name }}</td>
      <td>{{ $product->quantity}}</td>
      <td>{{ $product->price}}</td>
      <td>{{ $product->status}}</td>
      <td>{{ $product->description}}</td>
      <td class="d-flex gap-2">
        <a href="{{ route('product.show', $product->id) }}" class="btn btn-success btn-sm">show</a>
        <a href="{{ route('product.edit', $product->id) }}" class="btn btn-primary btn-sm">edit</a>
        <form action="{{ route('product.destroy', $product->id) }}" method="post">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm">delete</button>
        </form>
      </td>
    
    </tr>
    @endforeach
     
@else
    <tr>
      <td colspan="8" class="text-center">No Data Found!</td>
    </tr>

@endif
  </tbody>
</table>
   {{ $products->links() }}
       </div>
    </div>
  </div>
@endsection
