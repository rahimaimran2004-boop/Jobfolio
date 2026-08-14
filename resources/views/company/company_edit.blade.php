<form action="{{ route('company.update', $company->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label for="name">Name</label>
    <input type="text" name="name" id="name" value="{{ old('name', $company->name) }}"><br>
    <label for="email">Email</label>
    <input type="text" name="email" id="email" value="{{ old('email', $company->email) }}"><br>
    <label for="address">Address</label>
    <input type="text" name="address" id="address" value="{{ old('address', $company->address) }}"><br>
    <label for="industry">Industry</label>
    <input type="text" name="industry" id="industry" value="{{ old('industry', $company->industry) }}"><br>

    <button type="submit">Update</button>
</form>
