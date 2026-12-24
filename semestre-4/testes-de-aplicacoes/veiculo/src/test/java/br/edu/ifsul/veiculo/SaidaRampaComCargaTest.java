package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class SaidaRampaComCargaTest {
    private Banco bancoMotorista;
    private Banco bancoPassageiro;
    private Carro carro;
    private Motor motor;
    private Transmissao transmissao;
    private Painel painel;
    private SistemaEletrico se;
    private SistemaCombustivel sc;
    private Freio freio;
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
        bancoMotorista = new Banco();
        bancoPassageiro = new Banco();
    }

    @Test
    @DisplayName("Saída em rampa com carga (pessoas no banco)")
    void saidaRampaComCarga() {
        bancoMotorista.setOcupado(true);
        bancoPassageiro.setOcupado(true);
        motor.setRpm(3000);
        transmissao.setMarcha(1);

        painel.setRpm(motor.getRpm());
        painel.setMarchaAtual(transmissao.getMarchaAtual());

        assertTrue(bancoMotorista.isOcupado());
        assertTrue(bancoPassageiro.isOcupado());
        assertEquals(3000, painel.getRpm());
        assertEquals(1, painel.getMarchaAtual());
    }
}