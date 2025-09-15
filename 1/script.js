function Exercicio1(){
    const nome = prompt("Digite seu nome")
    const idade = Number(prompt("Digite sua idade"))
    if(typeof nome !== "string" || idade == 0){
        console.log("Erro")
    }
    window.alert(`O seu nome é ${nome}, e a sua idade é ${idade}`)
}
Exercicio1()