package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class ManobraReSeguraTest {
    private Carro carro;
    private Freio freio;
    private Luz luzRe;
    private Painel painel;
    private SistemaDirecao direcao;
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
        direcao = new SistemaDirecao();
        carro = new Carro(motor, se, sc, painel, transmissao, freio, direcao);
        luzRe = new Luz(Luz.Tipo.SETA);
    }

    @Test
    @DisplayName("Manobra de ré segura (sensores, freio, luz, painel)")
    void manobraReSegura() {
        freio.pressionarPedal();
        luzRe.ligar();
        direcao.ajustarAssistenciaVelocidade(10);
        transmissao.setMarcha(-1);

        painel.setMarchaAtual(transmissao.getMarchaAtual());
        painel.ativarLuzRe();

        assertTrue(freio.isPedalPressionado());
        assertTrue(luzRe.isLigada());
        assertEquals(100, direcao.getIntensidadeAssistencia());
        assertEquals(-1, painel.getMarchaAtual());
        assertTrue(painel.isLuzReAtiva());
    }
}