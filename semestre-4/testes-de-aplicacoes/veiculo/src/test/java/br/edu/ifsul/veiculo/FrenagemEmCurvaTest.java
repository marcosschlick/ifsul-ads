package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class FrenagemEmCurvaTest {
    private Carro carro;
    private Freio freio;
    private Suspensao suspensao;
    private SistemaDirecao direcao;
    private Painel painel;
    private Motor motor;
    private SistemaEletrico se;
    private SistemaCombustivel sc;
    private Transmissao transmissao;
    private Luz luzFreio;

    @BeforeEach
    void setup() {
        se = new SistemaEletrico();
        sc = new SistemaCombustivel();
        motor = new Motor();
        painel = new Painel();
        transmissao = new Transmissao();
        luzFreio = new Luz(Luz.Tipo.FREIO);
        freio = new Freio(luzFreio);
        suspensao = new Suspensao();
        direcao = new SistemaDirecao();
        carro = new Carro(motor, se, sc, painel, transmissao, freio, direcao);
    }

    @Test
    @DisplayName("Frenagem em curva (estabilidade simples)")
    void frenagemEmCurva() {
        motor.setRpm(3000);
        carro.frenagemEmCurva();

        assertTrue(freio.isPedalPressionado());
        assertEquals(2000, painel.getRpm()); // 3000 - 1000
    }
}