package br.edu.ifsul.testes;

import org.junit.jupiter.api.AfterEach;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;

import static org.junit.jupiter.api.Assertions.*;

class ContaTest {
    Conta contaOrigem;
    Conta contaDestino;

    @BeforeEach
    void setUp() {
        contaOrigem = new Conta();
        contaOrigem.setCliente("Marcos");
        contaOrigem.setNumero("321409504");
        contaOrigem.setSaldo(4929.50);

        contaDestino = new Conta();
        contaDestino.setCliente("William");
        contaDestino.setNumero("3549865685");
        contaDestino.setSaldo(929.50);  
    }

    @AfterEach
    void tearDown() {
    }

    @Test
    void verSaldo() {
    }

    @Test
    void sacar() {
    }

    @Test
    void depositar() {
    }

    @Test
    void transferir() {
    }

    @Test
    void getCliente() {
    }

    @Test
    void setCliente() {
    }

    @Test
    void getNumero() {
    }

    @Test
    void setNumero() {
    }

    @Test
    void getSaldo() {
    }

    @Test
    void setSaldo() {
    }
}