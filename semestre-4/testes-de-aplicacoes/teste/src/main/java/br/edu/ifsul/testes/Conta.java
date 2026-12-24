package br.edu.ifsul.testes;

public class Conta {
    private String cliente;
    private String numero;
    private double saldo;

    public void verSaldo() {
        System.out.println("Sr(a) " + this.cliente + ", seu saldo atual é " + this.saldo + " reais.");
    }

    public void sacar(double valor) {
        if (this.saldo < valor) {
            System.out.println("Não foi possível realizar o saque.");
        } else {
            System.out.println("Saldo anterior: " + this.saldo + " reais.");
            saldo -= valor;
            System.out.println("Saque realizado com sucesso.");
            this.verSaldo();
        }
    }

    public void depositar(double valor) {
        System.out.println("Saldo anterior: " + this.saldo + " reais.");
        saldo += valor;
        System.out.println("Debpósito realizado com sucesso.");
        this.verSaldo();
    }

    public void transferir(double valor, Conta contaDestino) {
        if (this.saldo < valor) {
            System.out.println("Não foi possível realizar a transferência.");
        } else {
            System.out.println("Saldo anterior: " + this.saldo + " reais.");
            saldo -= valor;
            contaDestino.setSaldo(contaDestino.getSaldo() + valor);
            System.out.println("Transferência realizada com sucesso.");
            this.verSaldo();
        }
    }

    public Conta() {}

    public Conta(String cliente, String numero, double saldo) {
        this.cliente = cliente;
        this.numero = numero;
        this.saldo = saldo;
    }

    public String getCliente() {
        return cliente;
    }

    public void setCliente(String cliente) {
        this.cliente = cliente;
    }

    public String getNumero() {
        return numero;
    }

    public void setNumero(String numero) {
        this.numero = numero;
    }

    public double getSaldo() {
        return saldo;
    }

    public void setSaldo(double saldo) {
        this.saldo = saldo;
    }
}
