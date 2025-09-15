// Inicializar las opciones de departamento al cargar la página
window.onload = function () {
  // Inicializar las opciones de departamento para personas
  var selectDepartamento = document.getElementById("departamento");
  for (var departamento in dataPeru) {
    var option = document.createElement("option");
    option.text = departamento;
    selectDepartamento.add(option);
  }

  /*
    var selectDepartamentoEmpresa = document.getElementById(
        "departamentoEmpresa",
    );
    for (var departamento in dataPeru2) {
        var option = document.createElement("option");
        option.text = departamento;
        selectDepartamentoEmpresa.add(option);
    }*/
};
