<?php

function dados(){
    $cidades = [ 
                ["id"=>1, "nome"=>"Ceres", "uf"=>"GO"],
                ["id"=>2, "nome"=>"Rialma", "uf"=>"GO"],
                ["id"=>3, "nome"=>"São Paulo", "uf"=>"SP"],
                ["id"=>4, "nome"=>"Goiânia", "uf"=>"GO"],
                ["id"=>5, "nome"=>"Rio de Janeiro", "uf"=>"RJ"],
                ["id"=>6, "nome"=>"Porto Alegre", "uf"=>"RS"],
                ["id"=>7, "nome"=>"Uberaba", "uf"=>"MG"],
                ["id"=>8, "nome"=>"Brasília", "uf"=>"DF"],
                ["id"=>9, "nome"=>"Curitiba", "uf"=>"PR"],
                ["id"=>10, "nome"=>"Salvador", "uf"=>"BA"]
    ];
    return $cidades;
}

function listar($dados){

    echo "<table class='table table-hover'>
            <thead class='table-light'>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>UF</th>
                    <th colspan='2'> Ações </th>
                </tr>
            </thead>
         ";
         foreach($dados as $cidades){
            $id = $cidades['id'];
            $cidade =  $cidades['nome'];
            $uf = $cidades['uf'];
            $url = "http://localhost:8050/exemplos/layout.php?";
            echo '
                <tbody>
                    <tr>
                        <td> '.$id.'</td>
                        <td> '.$cidade.' </td>
                        <td> '.$uf.' </td>
                        <td> <a href="'.$url.'op=editar&id='.$id.'" class="btn btn-primary">Editar</a> </td>
                        <td> <a href="'.$url.'op=excluir&id='.$id.'" class="btn btn-danger">Excluir</a> </td>
                    </tr>
                </tbody>
                  ';
         }
         echo "</table>";
}

?>