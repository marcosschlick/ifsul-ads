package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class SaidaEstacionamentoTest {
    private Transmissao transmissao;
    private Freio freio;
    private Luz luzRe;
    private Painel painel;
    private Carro carro;
    private Motor motor;
    private SistemaEletrico se;
    private SistemaCombustivel sc;
    private SistemaDirecao direcao;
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
    @DisplayName("Saída do estacionamento (luzes, marcha, freio de estacionamento)")
    void saidaEstacionamento() {
        transmissao.ativarFreioEstacionamento();
        carro.saidaEstacionamento();

        assertFalse(transmissao.isFreioEstacionamentoAtivo());
        assertFalse(freio.isPedalPressionado());
        assertTrue(painel.isLuzReAtiva());
        assertEquals(-1, painel.getMarchaAtual());
    }
}