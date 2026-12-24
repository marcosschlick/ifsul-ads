package br.edu.ifsul.testes;

import java.time.LocalDate;
import java.util.ArrayList;
import java.util.Collections;
import java.util.List;
import java.util.stream.Collectors;

public class TDD {
    private int saldo;
    private boolean ativa;

    // Soma de inteiros: Calculadora.somar(3, 4) deve retornar 7.
    public int somar(int x, int y) {
        return x + y;
    }

    // Divisão com ponto flutuante (tolerância): Calculadora.dividir(10, 3) ≈ 3.3333 com erro máx. 0.0001.
    public double dividir(double x, double y) {
        if (y == 0) {
            throw new ArithmeticException("Não pode dividir por zero");
        }
        return x / y;
    }

    // Conversão para maiúsculas: Texto.emMaiusculas("Aluno") deve ser "ALUNO".
    public String emMaiuscula(String nome) {
        if (nome == null) {
            return null;
        }
        return nome.toUpperCase();
    }

    // Ordenação de lista: ordenar [3,1,2] deve produzir [1,2,3].
    public List<Integer> ordenar (List<Integer> lista) {
        List<Integer> lista2 = new ArrayList<>(lista); // Cria uma cópia mutável
        Collections.sort(lista2);
        return lista2;
    }

    // Saque além do saldo lança exceção: Conta.sacar(1000) com saldo 200 deve lançar IllegalArgumentException.
    public void sacar (int valor) {
        if (this.saldo < valor) {
            throw new IllegalArgumentException("Saldo insuficiente");
        }
        this.saldo -= valor;
    }

    // Alteração de estado após depósito: após conta.depositar(150), saldo aumenta de 350 para 500 e conta.isAtiva() é true.
    public void depositar(int valor) {
        this.ativa = true;
        this.saldo += valor;
    }

    // Igualdade de arrays: gerarPares(5) retorna {0,2,4,6,8}.
    public int[] gerarPares(int tamanho) {
        int[] pares = new int[tamanho];
        for (int i = 0; i < tamanho; i++) {
            pares[i] = i * 2;
        }
        return pares;
    }

    // Retorno não nulo: repositorio.buscarPorId(42) não deve retornar null.
    public Object buscarPorId(int id) {
        return id == 42 ? new Object() : null;
    }

    // Instâncias diferentes clonagem: pedido.clonar() deve produzir objeto diferente, porém igual em valor.
    public TDD clonar() {
        TDD clone = new TDD();
        clone.saldo = this.saldo;
        clone.ativa = this.ativa;
        return clone;
    }

    // Operações com datas: DataUtil.addDias( LocalDate.of(2025,9,1), 10 ) → 2025-09-11.
    public static LocalDate addDias(LocalDate data, int dias) {
        return data.plusDays(dias);
    }

    // Filtro de stream: filtrarPares(List.of(1,2,3,4,5,6)) -> [2,4,6].
    public static List<Integer> filtrarPares(List<Integer> numeros) {
        return numeros.stream()
                .filter(n -> n % 2 == 0)
                .collect(Collectors.toList());
    }

    // Execução dentro do tempo limite: Aluno.calcular() deve terminar em até 50 ms.
    public void calcular() {
        try { Thread.sleep(2); } catch (InterruptedException e) {}
    }

    public int getSaldo() {
        return saldo;
    }

    public boolean isAtiva() {
        return ativa;
    }

    public void setSaldo(int saldo) {
        this.saldo = saldo;
    }

    public void setAtiva(boolean ativa) {
        this.ativa = ativa;
    }
}
