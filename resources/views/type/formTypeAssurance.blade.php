@extends('template')

@section('content')
    <form action="{{ route($typeAssurance->id ? 'updateTypeAssurance' : 'storeTypeAssurance')}}" method="POST">
        @method($typeAssurance->id ? 'PUT' : 'POST')
        @csrf
        <input name="id" class="form-control" value="{{$typeAssurance->id}}" hidden>
        <label>Libelle</label>
        <input name="libelle" class="form-control" value="{{$typeAssurance->libelle}}">
        <button class="btn btn-primary" type="submit">{{$typeAssurance->id ? 'Update' : 'Add'}}</button>
        <button class="btn btn-danger" type="reset">Annuler</button>
    </form>

@endsection
