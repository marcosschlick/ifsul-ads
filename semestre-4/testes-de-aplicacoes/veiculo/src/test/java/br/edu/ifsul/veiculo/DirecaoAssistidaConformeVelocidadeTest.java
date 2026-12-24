package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class DirecaoAssistidaConformeVelocidadeTest {
    private Carro carro;
    private SistemaDirecao direcao;
    private Motor motor;
    private SistemaEletrico se;
    private SistemaCombustivel sc;
    private Painel painel;
    private Transmissao transmissao;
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
    @DisplayName("Direção assistida conforme velocidade")
    void direcaoAssistidaConformeVelocidade() {
        carro.setVelocidade(20);
        assertEquals(100, direcao.getIntensidadeAssistencia());

        carro.setVelocidade(60);
        assertEquals(50, direcao.getIntensidadeAssistencia());
    }
}