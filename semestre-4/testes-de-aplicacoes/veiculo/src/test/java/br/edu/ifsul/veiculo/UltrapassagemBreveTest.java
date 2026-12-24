package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class UltrapassagemBreveTest {
    private Carro carro;
    private Transmissao transmissao;
    private Motor motor;
    private SistemaDirecao direcao;
    private Painel painel;
    private SistemaEletrico se;
    private SistemaCombustivel sc;
    private Freio freio;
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
        direcao = new SistemaDirecao();
        carro = new Carro(motor, se, sc, painel, transmissao, freio, direcao);
    }

    @Test
    @DisplayName("Ultrapassagem breve (kickdown, direção e estabilidade)")
    void ultrapassagemBreve() {
        transmissao.setMarcha(4);
        painel.setMarchaAtual(4);

        carro.ultrapassagemBreve();

        assertEquals(2800, painel.getRpm()); // 800 + 2000
        assertEquals(3, painel.getMarchaAtual()); // Marcha reduzida
    }
}