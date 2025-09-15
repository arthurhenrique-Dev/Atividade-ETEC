let n1, n2 = 0
let resultado = 0

n1 = Number(prompt("Digite um número"))
n2 = Number(prompt("Digite outro número"))

function EscolhaOperacao(opcao){

    let contaRealizada = false
    while(contaRealizada != true){
        opcao = prompt("Escolha qual operacao deseja fazer (+,-,*,/)")
        switch (opcao){
            case "+":
                Soma()
                contaRealizada = true
                break
            case "-":
                Subtracao() 
                contaRealizada = true
                break
            case "*":
                Multiplicacao()
                contaRealizada = true
                break
            case "/":
                Divisao()
                contaRealizada = true
                break
            default:
                window.alert("Opção inválida")              
        }
    }
}

function TextoResultado(resultado){
    window.alert(`O resultado é ${resultado}`)
}
function Soma(){
   resultado = n1 +  n2
   TextoResultado(resultado)
}
function Subtracao(){
   resultado = n1 -  n2
   TextoResultado(resultado)
}
function Multiplicacao(){
   resultado = n1 *  n2
   TextoResultado(resultado)
}
function Divisao(){
   resultado = n1 / n2
   TextoResultado(resultado)
}
EscolhaOperacao()


