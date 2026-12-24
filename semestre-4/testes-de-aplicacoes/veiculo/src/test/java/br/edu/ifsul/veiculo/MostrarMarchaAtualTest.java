package br.edu.ifsul.veiculo;

import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import static org.junit.jupiter.api.Assertions.*;

public class MostrarMarchaAtualTest {
    private Transmissao transmissao;
    private Painel painel;

    @BeforeEach
    void setup() {
        transmissao = new Transmissao();
        painel = new Painel();
    }

    @Test
    @DisplayName("Mostrar marcha atual no painel")
    void mostrarMarchaAtual() {
        transmissao.setMarcha(3);
        painel.setMarchaAtual(transmissao.getMarchaAtual());

        assertEquals(3, painel.getMarchaAtual());
    }
}