@extends('base')

@section('tituloPagina')
    Gerenciar Alunos
@stop

@section('linkInicio')
    <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-houses"></i> Início</a>
@stop

@section('conteudoPrincipal')
  <div class="row">
    <div class="col-4">
    </div>
    <div class="col-4">
        <form action="{{route('observacao.cadastrar')}}" method="POST">
            <fieldset class="border rounded shadow-sm p-4 h-100">
                <label for="staticEmail" class="col-sm-2 col-form-label">Observação</label>
                <div class="col-sm-10">
                    <textarea id="descricao" name="descricao" rows="6" cols="40" placeholder="Digite aqui a observação"></textarea>
                </div>
                <div>
                <label for="exampleSelect1" class="form-label mt-4">Disciplina</label>
                <select class="form-select" id="exampleSelect1">
                    <option>1</option>
                    <option>2</option>
                    <option>3</option>
                    <option>4</option>
                    <option>5</option>
                </select>
                </div>
                <button type="button" class="btn btn-success">Registrar</button>
            </fieldset>
        </form>
    </div>
    <div class="col-4">
        <ul class="list-group border rounded shadow-sm p-4 h-100">

            <legend class="text-center">Chamados</legend>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Cras justo odio
                <span class="badge bg-primary rounded-pill">14</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Dapibus ac facilisis in
                <span class="badge bg-primary rounded-pill">2</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Morbi leo risus
                <span class="badge bg-primary rounded-pill">1</span>
            </li>
        </ul>
    </div>
  </div>
  <!-- Tabs -->
  <div class="row mt-5">
    <div class="col-12">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active" data-bs-toggle="tab" href="#minhasObservacoes" aria-selected="true" role="tab">Minhas Observações</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#outrosProfessores" aria-selected="false" tabindex="-1" role="tab">Outros Professores</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="#SAP" aria-selected="false" tabindex="-1" role="tab">SAP</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="#CAPNE" aria-selected="false" tabindex="-1" role="tab">CAPNE</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="#coordenacao" aria-selected="false" tabindex="-1" role="tab">Coordenação</a>
            </li>
        </ul>
        <div id="myTabContent" class="tab-content">
            <div class="tab-pane fade show active" id="minhasObservacoes" role="tabpanel">
                <p>Raw denim you probably haven't heard of them jean shorts Austin. Nesciunt tofu stumptown aliqua, retro synth master cleanse. Mustache cliche tempor, williamsburg carles vegan helvetica. Reprehenderit butcher retro keffiyeh dreamcatcher synth. Cosby sweater eu banh mi, qui irure terry richardson ex squid. Aliquip placeat salvia cillum iphone. Seitan aliquip quis cardigan american apparel, butcher voluptate nisi qui.</p>
            </div>
            <div class="tab-pane fade" id="outrosProfessores" role="tabpanel">
                <p>Food truck fixie locavore, accusamus mcsweeney's marfa nulla single-origin coffee squid. Exercitation +1 labore velit, blog sartorial PBR leggings next level wes anderson artisan four loko farm-to-table craft beer twee. Qui photo booth letterpress, commodo enim craft beer mlkshk aliquip jean shorts ullamco ad vinyl cillum PBR. Homo nostrud organic, assumenda labore aesthetic magna delectus mollit.</p>
            </div>
            <div class="tab-pane fade" id="SAP">
                <p>Etsy mixtape wayfarers, ethical wes anderson tofu before they sold out mcsweeney's organic lomo retro fanny pack lo-fi farm-to-table readymade. Messenger bag gentrify pitchfork tattooed craft beer, iphone skateboard locavore carles etsy salvia banksy hoodie helvetica. DIY synth PBR banksy irony. Leggings gentrify squid 8-bit cred pitchfork.</p>
            </div>
            <div class="tab-pane fade" id="CAPNE">
                <p>Trust fund seitan letterpress, keytar raw denim keffiyeh etsy art party before they sold out master cleanse gluten-free squid scenester freegan cosby sweater. Fanny pack portland seitan DIY, art party locavore wolf cliche high life echo park Austin. Cred vinyl keffiyeh DIY salvia PBR, banh mi before they sold out farm-to-table VHS viral locavore cosby sweater.</p>
            </div>
            <div class="tab-pane fade" id="coordenacao">
                <p>Trust fund seitan letterpress, keytar raw denim keffiyeh etsy art party before they sold out master cleanse gluten-free squid scenester freegan cosby sweater. Fanny pack portland seitan DIY, art party locavore wolf cliche high life echo park Austin. Cred vinyl keffiyeh DIY salvia PBR, banh mi before they sold out farm-to-table VHS viral locavore cosby sweater.</p>
            </div>
        </div>
    </div>
  </div>
@stop


