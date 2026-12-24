package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class ControleCruzeiroUrbanoTest {
    private Carro carro;
    private Motor motor;
    private SistemaCombustivel sc;
    private Painel painel;
    private SistemaDirecao direcao;
    private SistemaEletrico se;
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
    @DisplayName("Controle simples de cruzeiro urbano")
    void controleCruzeiroUrbano() {
        motor.setRpm(3000);
        sc.setNivelCombustivel(50.0);
        direcao.ajustarAssistenciaVelocidade(60);

        painel.setRpm(motor.getRpm());

        assertEquals(3000, painel.getRpm());
        assertTrue(sc.getNivelCombustivel() > 10.0);
        assertEquals(50, direcao.getIntensidadeAssistencia());
    }
}