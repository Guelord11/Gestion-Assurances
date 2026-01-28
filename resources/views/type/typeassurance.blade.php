
@extends('template')

@section('content')
    <a class="btn btn-success" href="{{route('addTypeAssurance')}}">Ajouter</a>
<table class="table table-striped mt-5">
    <tr>
        <td>Id</td>
        <td>Libelle</td>
        <td>Action(s)</td>

    </tr>
    @foreach($typeAssur as $t)

        <tr>
            <td>{{$t->id}}</td>
            <td>{{$t->libelle}}</td>

            <td>
                <form action="{{route('deleteTypeAssurance',[$t->id])}}", method="POST">
                    @csrf
                    @method('delete')
                    <button class="btn btn-danger">Supprimer </button>
                </form>

                <a class="btn btn-primary" href="{{route('editTypeAssurance', [$t->id])}}">Modifier  </a>
            </td>
        </tr>

    @endforeach
</table>
    {{$typeAssur->links()}}
@endsection
