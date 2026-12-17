package com.example.easygymapp;

import android.os.Bundle;
import android.os.SystemClock;
import android.widget.TextView;
import android.widget.Toast;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

import com.android.volley.DefaultRetryPolicy;
import com.android.volley.Request;
import com.android.volley.toolbox.StringRequest;
import com.google.android.material.textfield.TextInputEditText;

public class SettingsActivity extends AppCompatActivity {

    private TextInputEditText etHost, etPort, etPath;
    private TextView tvStatus;
    private Prefs prefs;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_settings);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.settingsRoot), (v, insets) -> {
            Insets bars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(bars.left, bars.top, bars.right, bars.bottom);
            return insets;
        });

        prefs = new Prefs(this);
        etHost = findViewById(R.id.etHost);
        etPort = findViewById(R.id.etPort);
        etPath = findViewById(R.id.etPath);
        tvStatus = findViewById(R.id.tvStatus);

        etHost.setText(prefs.getHost());
        etPort.setText(prefs.getPort());
        etPath.setText(prefs.getPath());

        findViewById(R.id.btnTest).setOnClickListener(v -> testConnection());
        findViewById(R.id.btnSave).setOnClickListener(v -> save());
    }

    private String text(TextInputEditText field) {
        return field.getText() == null ? "" : field.getText().toString().trim();
    }

    private void save() {
        String host = text(etHost);
        String port = text(etPort);
        if (host.isEmpty() || port.isEmpty()) {
            Toast.makeText(this, R.string.settings_fill, Toast.LENGTH_SHORT).show();
            return;
        }
        prefs.saveServer(host, port, text(etPath));
        Toast.makeText(this, R.string.settings_saved, Toast.LENGTH_SHORT).show();
        finish();
    }

    /** Testa com o que esta escrito nos campos, sem guardar. */
    private void testConnection() {
        String base = Prefs.buildBaseUrl(text(etHost), text(etPort), text(etPath));
        final long inicio = SystemClock.elapsedRealtime();
        tvStatus.setText(R.string.settings_testing);

        StringRequest request = new StringRequest(Request.Method.GET, base + "/aula/contagem",
                response -> mostrarEstado(200, inicio),
                error -> {
                    if (error.networkResponse != null) {
                        mostrarEstado(error.networkResponse.statusCode, inicio);
                    } else {
                        tvStatus.setText(getString(R.string.settings_fail) + "\n" + error);
                    }
                });
        request.setRetryPolicy(new DefaultRetryPolicy(5000, 0, 1f));
        VolleySingleton.getInstance(this).add(request);
    }

    private void mostrarEstado(int codigo, long inicio) {
        long ms = SystemClock.elapsedRealtime() - inicio;
        if (codigo == 200 || codigo == 401) {
            tvStatus.setText(getString(R.string.settings_ok, codigo, ms));
        } else {
            tvStatus.setText(getString(R.string.settings_check_path, codigo));
        }
    }
}