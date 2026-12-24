package br.edu.ifsul.testes;

public class App {
    public static void main(String[] args) {


        Conta contaMarcos = new Conta("Marcos", "123456790", 200);
        Conta contaWilliam = new Conta("William", "0987654321", 2300);

        contaMarcos.verSaldo();
        contaWilliam.verSaldo();

        contaMarcos.transferir(250, contaWilliam);
    }
}
