package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class AvisoCombustivelBaixoTest {
    private SistemaCombustivel sc;
    private Painel painel;
    private Luz luzAlerta;

    @BeforeEach
    void setup() {
        sc = new SistemaCombustivel();
        painel = new Painel();
        luzAlerta = new Luz(Luz.Tipo.INTERNA);
    }

    @Test
    @DisplayName("Aviso de combustível baixo ao ligar")
    void avisoCombustivelBaixo() {
        sc.setNivelCombustivel(5.0);

        if (sc.isCombustivelBaixo()) {
            painel.ativarAlertaCombustivel();
            luzAlerta.ligar();
        }

        assertTrue(painel.isAlertaCombustivelAtivo());
        assertTrue(luzAlerta.isLigada());
    }
}